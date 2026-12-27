<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Resend;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'from' => 'required|string|min:5|max:255',
            'to' => 'required|string|min:5|max:255',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ], [], ['from' => 'pickup location', 'to' => 'drop-off location']);

        $fromAddress = $request->input('from');
        $toAddress = $request->input('to');
        $customerName = $request->input('name');
        $customerPhone = $request->input('phone');

        try {
            // Get coordinates for pickup location to check service area
            $pickupCoords = $this->getCoordinates($fromAddress);
            if (! $pickupCoords) {
                return $this->retryQuote($request, 'pickup_not_found',
                    'We couldn’t locate the pickup. Try a street address with the city and state, or call with a nearby landmark.');
            }

            // Check if pickup is within service area
            $distanceFromSpokane = $this->calculateDistanceFromSpokane($pickupCoords['lat'], $pickupCoords['lng']);
            if ($distanceFromSpokane > config('towing.service_area.max_pickup_distance')) {
                return $this->retryQuote($request, 'outside_service_area',
                    'This pickup is outside our online quote area. Call to check availability and pricing for this trip.');
            }

            // Calculate distance between pickup and dropoff
            $result = $this->calculateDistance($fromAddress, $toAddress);

            if (! $result) {
                return $this->retryQuote($request, 'distance_failed',
                    'We couldn’t find a driving route. Check both locations or call us for an estimate.');
            }

            $distance = (int) ceil($result['distance']);
            $duration = $result['duration'];

            // Calculate pricing
            $hookFee = config('towing.pricing.hook_fee');
            $perMile = config('towing.pricing.per_mile');
            $minimumCharge = config('towing.pricing.minimum_charge');

            $mileageCharge = $distance * $perMile;
            $totalCharge = $hookFee + $mileageCharge;

            // Apply minimum charge
            $finalCharge = max($totalCharge, $minimumCharge);

            // Save quote to database
            $quote = Quote::create([
                'from_address' => $fromAddress,
                'to_address' => $toAddress,
                'customer_name' => $customerName,
                'customer_phone' => $customerPhone,
                'distance' => $distance,
                'duration' => $duration,
                'hook_fee' => $hookFee,
                'mileage_charge' => $mileageCharge,
                'total' => $finalCharge,
                'is_minimum' => $finalCharge == $minimumCharge,
                'status' => 'quoted',
                'quoted_at' => now(),
            ]);

            // Send email notification
            $this->sendQuoteNotification($quote);

            // Redirect to the quote display page (PRG pattern)
            return redirect()->route('quote.show', $quote->uuid)
                ->with('analytics_event', 'quote_created')
                ->with('analytics', [
                    'event' => 'Quote Created',
                    'props' => ['miles' => $distance, 'total' => (float) $finalCharge, 'minimum' => $finalCharge == $minimumCharge],
                    'user' => ['name' => $customerName, 'phone' => $customerPhone],
                ]);

        } catch (\Exception $e) {
            Log::error('Quote creation failed', ['exception_type' => $e::class]);

            return $this->retryQuote($request, 'server_error',
                'The estimate service didn’t respond. Please try again or call to get your price.');
        }
    }

    private function retryQuote(Request $request, string $reason, string $message)
    {
        return redirect()->route('quote.error')
            ->withInput($request->only('from', 'to', 'name', 'phone'))
            ->with('error', $message)
            ->with('analytics', ['event' => 'Quote Error', 'props' => ['reason' => $reason]]);
    }

    public function show(Quote $quote)
    {
        return view('quote', compact('quote'));
    }

    public function error()
    {
        return view('quote-error');
    }

    private function calculateDistance($from, $to)
    {
        $apiKey = config('towing.google_maps.api_key');

        if (empty($apiKey)) {
            return null;
        }

        $response = Http::timeout(10)->get('https://maps.googleapis.com/maps/api/distancematrix/json', [
            'origins' => $from,
            'destinations' => $to,
            'units' => 'imperial',
            'key' => $apiKey,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            $element = $data['rows'][0]['elements'][0] ?? [];
            if (($data['status'] ?? null) === 'OK' && ($element['status'] ?? null) === 'OK'
                && is_numeric($element['distance']['value'] ?? null) && is_numeric($element['duration']['value'] ?? null)) {
                return [
                    'distance' => round($element['distance']['value'] * 0.000621371, 1),
                    'duration' => round($element['duration']['value'] / 60),
                ];
            }
        }

        return null;
    }

    private function getCoordinates($address)
    {
        $apiKey = config('towing.google_maps.api_key');

        if (empty($apiKey)) {
            return null;
        }

        // GPS may work on a highway where the browser cannot find a street
        // address. Check that pickup against the same radius before routing.
        if (preg_match('/^(-?\d{1,2}\.\d+),\s*(-?\d{1,3}\.\d+)$/', $address, $point)) {
            if (abs((float) $point[1]) > 90 || abs((float) $point[2]) > 180) {
                return null;
            }

            return ['lat' => (float) $point[1], 'lng' => (float) $point[2]];
        }

        $response = Http::timeout(10)->get('https://maps.googleapis.com/maps/api/geocode/json', [
            'address' => $address,
            'key' => $apiKey,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            $location = $data['results'][0]['geometry']['location'] ?? [];
            if (($data['status'] ?? null) === 'OK' && is_numeric($location['lat'] ?? null) && is_numeric($location['lng'] ?? null)) {
                return ['lat' => $location['lat'], 'lng' => $location['lng']];
            }
        }

        return null;
    }

    private function calculateDistanceFromSpokane($lat, $lng)
    {
        $centerLat = config('towing.service_area.center_lat');
        $centerLng = config('towing.service_area.center_lng');

        $earthRadius = 3959; // miles

        $latDiff = deg2rad($lat - $centerLat);
        $lngDiff = deg2rad($lng - $centerLng);

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
            cos(deg2rad($centerLat)) * cos(deg2rad($lat)) *
            sin($lngDiff / 2) * sin($lngDiff / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    private function sendQuoteNotification($quoteRecord)
    {
        $resendKey = config('services.resend.key');
        $notificationEmail = config('towing.notification_email');

        if (empty($resendKey) || empty($notificationEmail)) {
            Log::warning('Resend key or notification email not configured');

            return;
        }

        try {
            $resend = Resend::client($resendKey);

            $customerName = $quoteRecord->customer_name ?? 'Unknown';
            $resend->emails->send([
                'from' => 'Spokane Towing <spokanetowing@e.ravenfab.com>',
                'to' => [$notificationEmail],
                'subject' => "New Quote from {$customerName} - \${$quoteRecord->total}",
                'html' => $this->buildQuoteEmailHtml($quoteRecord),
            ]);

            Log::info("Quote notification email sent for quote #{$quoteRecord->quote_number}");
        } catch (\Exception $e) {
            Log::error('Failed to send quote notification email: '.$e->getMessage());
        }
    }

    private function buildQuoteEmailHtml($quote)
    {
        $quotedAt = $quote->quoted_at->format('M j, Y g:i A');
        $customerName = e($quote->customer_name ?? 'Not provided');
        $customerPhone = e($quote->customer_phone ?? 'Not provided');
        $pickup = e($quote->from_address);
        $dropoff = e($quote->to_address);

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f4f4f4;">
        <tr>
            <td align="center" style="padding: 20px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); padding: 30px; text-align: center;">
                            <h1 style="margin: 0 0 8px 0; color: #ffffff; font-size: 28px; font-weight: bold;">New Instant Quote</h1>
                            <p style="margin: 0; color: #94a3b8; font-size: 16px;">Quote #{$quote->quote_number}</p>
                        </td>
                    </tr>

                    <!-- Customer Info -->
                    <tr>
                        <td style="padding: 20px 30px 0 30px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #dc2626; border-radius: 10px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                                                    <span style="color: rgba(255,255,255,0.8); font-size: 14px;">Customer</span><br>
                                                    <span style="color: #ffffff; font-size: 18px; font-weight: bold;">{$customerName}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 12px 0 0 0;">
                                                    <span style="color: rgba(255,255,255,0.8); font-size: 14px;">Phone</span><br>
                                                    <span style="color: #ffffff; font-size: 18px; font-weight: bold;">{$customerPhone}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Timestamp -->
                    <tr>
                        <td style="padding: 20px 30px 0 30px;">
                            <p style="margin: 0; color: #6b7280; font-size: 14px;">Quote generated on {$quotedAt}</p>
                        </td>
                    </tr>

                    <!-- Route Details -->
                    <tr>
                        <td style="padding: 20px 30px 0 30px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0;">
                                                    <span style="color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Pickup Location</span><br>
                                                    <span style="color: #1f2937; font-size: 15px; font-weight: 500;">{$pickup}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 10px 0; border-bottom: 1px solid #e2e8f0;">
                                                    <span style="color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Drop-off Location</span><br>
                                                    <span style="color: #1f2937; font-size: 15px; font-weight: 500;">{$dropoff}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 10px 0;">
                                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                                        <tr>
                                                            <td width="50%">
                                                                <span style="color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Distance</span><br>
                                                                <span style="color: #1f2937; font-size: 15px; font-weight: 500;">{$quote->distance} miles</span>
                                                            </td>
                                                            <td width="50%">
                                                                <span style="color: #6b7280; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Est. Drive Time</span><br>
                                                                <span style="color: #1f2937; font-size: 15px; font-weight: 500;">{$quote->duration} mins</span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Pricing -->
                    <tr>
                        <td style="padding: 20px 30px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                                        <tr>
                                                            <td style="color: #6b7280; font-size: 14px;">Hook Fee</td>
                                                            <td align="right" style="color: #1f2937; font-size: 14px; font-weight: 500;">\${$quote->hook_fee}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                                        <tr>
                                                            <td style="color: #6b7280; font-size: 14px;">Mileage ({$quote->distance} mi)</td>
                                                            <td align="right" style="color: #1f2937; font-size: 14px; font-weight: 500;">\${$quote->mileage_charge}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 15px 0 5px 0;">
                                                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                                        <tr>
                                                            <td style="color: #1f2937; font-size: 16px; font-weight: bold;">Total Quote</td>
                                                            <td align="right" style="color: #16a34a; font-size: 28px; font-weight: bold;">\${$quote->total}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px; text-align: center;">
                            <p style="margin: 0 0 15px 0; color: #6b7280; font-size: 14px; font-style: italic;">The customer may call or proceed to book this tow.</p>
                            <p style="margin: 0; color: #9ca3af; font-size: 13px;">Spokane Towing | (509) 797-7999</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }
}
