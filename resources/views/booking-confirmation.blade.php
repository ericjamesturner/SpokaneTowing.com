@extends('layouts.public', ['private' => true])

@section('title', 'Booking Details | Spokane Towing')
@section('description', 'Review your towing details or call Spokane Towing.')

@section('main')
    <section class="wrap confirmation">
        <h1>Booking details</h1>
        @if ($details = session('booking_details'))
            <p>Call to confirm the pickup time and final price.</p>
            <dl class="confirmation-details receipt">
                @foreach ([
                    'Name' => 'customerName', 'Phone' => 'customerPhone', 'Email' => 'customerEmail',
                    'Home address' => 'homeAddress', 'Vehicle' => 'vehicleInfo', 'Problem' => 'problem',
                    'Pickup' => 'fromAddress', 'Drop-off' => 'toAddress', 'Submitted' => 'bookingTime',
                ] as $label => $key)
                    @isset($details[$key])
                        <div><dt>{{ $label }}</dt><dd>{{ $details[$key] }}</dd></div>
                    @endisset
                @endforeach
                @isset($details['quote'])
                    <div><dt>Distance</dt><dd>{{ $details['quote']['distance'] ?? '—' }} mi</dd></div>
                    <div><dt>Drive time</dt><dd>{{ $details['quote']['duration'] ?? '—' }} min</dd></div>
                    @foreach (['Hook fee' => 'hookFee', 'Mileage' => 'mileageCharge', 'Estimated total' => 'total'] as $label => $key)
                        @isset($details['quote'][$key])
                            <div><dt>{{ $label }}</dt><dd>${{ number_format($details['quote'][$key], 2) }}</dd></div>
                        @endisset
                    @endforeach
                @endisset
            </dl>
        @else
            <p>There’s no booking on this page. To check a pickup or arrange a tow, call us with your location.</p>
        @endif
        @include('partials.confirmation-actions')
    </section>
@endsection
