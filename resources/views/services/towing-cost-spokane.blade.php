@extends('layouts.service-page')

@section('title', 'Towing Cost in Spokane | $200 Minimum, $6 per Mile After 10')
@section('description', 'Standard car tows up to 10 miles are estimated at $200 before tax. Check sample prices and get a quote for your route. Call (509) 797-7999.')

@section('service-type', 'Towing')
@section('hero-title', 'How much is a tow in Spokane?')
@section('hero-subtitle', 'A standard car tow of up to 10 miles is about $200 before tax. Each additional mile adds $6. Call with your pickup and drop-off to confirm the total.')

@section('content')
    <h2>What your trip might cost</h2>
    @php($rates = config('towing.pricing'))
    <p>The estimate uses a ${{ number_format($rates['hook_fee']) }} hook fee to load your car, plus ${{ number_format($rates['per_mile']) }} per mile from pickup to drop-off, with a ${{ number_format($rates['minimum_charge']) }} minimum.</p>
    <table class="rates">
        <caption>Standard car towing estimates before tax</caption>
        <thead>
            <tr><th scope="col">Tow distance</th><th scope="col">Hook + mileage</th><th scope="col">Estimate</th></tr>
        </thead>
        <tbody>
            @foreach ([5, 10, 15, 20, 30, 50] as $miles)
                @php($mileage = $miles * $rates['per_mile'])
                <tr>
                    <th scope="row">{{ $miles }} miles</th>
                    <td>${{ number_format($rates['hook_fee']) }} + ${{ number_format($mileage) }}</td>
                    <td>${{ number_format(max($rates['minimum_charge'], $rates['hook_fee'] + $mileage)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>Use the <a href="#quote">quick quote</a> for the driving distance between your pickup and destination. We round to a tenth of a mile, then up to the next whole mile for pricing.</p>
    <h3>What could change the price?</h3>
    <p>Tell us about a garage with limited clearance, crash damage, wheels that won’t roll or a car that needs <a href="/winch-out-recovery">pulling out of a ditch</a>. Extra work and special equipment are priced separately. Call for <a href="/heavy-duty-towing">heavy trucks and RVs</a> or <a href="/motorcycle-towing">motorcycles</a>.</p>
    <h3>What if I just need a jump or a tire change?</h3>
    <p>That’s a separate <a href="/roadside-assistance">roadside service</a>. Call with your location and what you drive for the cost. The tow minimum only applies to towing.</p>
    <h3>Can I keep the cost down?</h3>
    <p>If you have roadside coverage through your insurer, check whether it requires approval or a specific provider. Ask your shop about after-hours drop-off so you don’t have to move the car twice.</p>
@endsection
