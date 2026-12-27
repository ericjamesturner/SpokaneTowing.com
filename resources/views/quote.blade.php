@extends('layouts.public', ['private' => true])

@section('title', 'Your Towing Quote | Spokane Towing')
@section('description', 'Review your estimated towing price and route. Call to confirm the price and book your tow.')

@section('main')
    <div class="result-page">
        <div class="wrap result-grid">
            <section class="result-summary">
                <p class="eyebrow">Quote {{ $quote->quote_number }}</p>
                <h1>Your towing estimate</h1>
                <p class="price">${{ number_format($quote->total, 2) }}</p>
                <p class="tax">Before applicable sales tax</p>
                <a href="tel:+15097977999" class="button button-call"><x-icon name="phone"/> Call (509) 797-7999 to book</a>
                <p>Call to confirm your final price and arrival time. Getting a quote doesn’t send a truck.</p>
                <details class="cost-breakdown">
                    <summary>Price breakdown <x-icon name="chevron"/></summary>
                    <dl class="receipt">
                        <div><dt>Hook fee</dt><dd>${{ number_format($quote->hook_fee, 2) }}</dd></div>
                        <div><dt>Mileage ({{ (float) $quote->distance }} mi)</dt><dd>${{ number_format($quote->mileage_charge, 2) }}</dd></div>
                        @if ($quote->is_minimum && $quote->total > $quote->hook_fee + $quote->mileage_charge)
                            <div><dt>Adjustment to minimum</dt><dd>${{ number_format($quote->total - $quote->hook_fee - $quote->mileage_charge, 2) }}</dd></div>
                        @endif
                        <div><dt>Estimated total</dt><dd>${{ number_format($quote->total, 2) }}</dd></div>
                    </dl>
                    @if ($quote->is_minimum)
                        <p>The minimum service charge applies to this route.</p>
                    @endif
                </details>
            </section>
            <section class="result-route">
                <h2>Your route</h2>
                @include('partials.trip')
                <p class="journey">
                    <span><x-icon name="route"/> {{ (float) $quote->distance }} mi</span>
                    <span><x-icon name="clock"/> {{ $quote->duration }} min drive</span>
                </p>
                <div class="route-map" id="map" data-directions data-from="{{ $quote->from_address }}" data-to="{{ $quote->to_address }}" hidden></div>
                <a href="/quote" class="text-link"><x-icon name="back"/> Get another quote</a>
            </section>
        </div>
    </div>
@endsection
