@extends('layouts.public', ['private' => true])

@section('title', 'Your Tow Request | Spokane Towing')
@section('description', 'Review your route and call to confirm your towing arrangements.')

@section('main')
    <section class="wrap confirmation">
        <p class="eyebrow">Quote {{ $quote->quote_number }}</p>
        <h1>{{ $quote->booked_at ? 'Request received' : 'Your towing estimate' }}</h1>
        <p>Call to confirm the pickup time and final price with a dispatcher.</p>
        @include('partials.confirmation-actions')
        <div class="confirmation-details">
            <h2>${{ number_format($quote->total, 2) }} before tax</h2>
            <p>{{ $quote->customer_name }} {{ $quote->customer_phone }}</p>
            @include('partials.trip')
        </div>
    </section>
@endsection
