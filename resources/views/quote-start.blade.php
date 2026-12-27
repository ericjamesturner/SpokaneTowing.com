@extends('layouts.public')

@section('title', 'Towing Quote in Spokane | Spokane Towing')
@section('description', 'Get a towing estimate with your pickup and drop-off locations. Call (509) 797-7999 to confirm your price and arrange a tow in Spokane or North Idaho.')

@push('schema')
    @include('partials.schema-breadcrumb', ['items' => [
        ['name' => 'Home', 'url' => url('/')],
        ['name' => 'Towing Quote', 'url' => route('quote.start')],
    ]])
@endpush

@section('main')
    <div class="quote-start estimate-start">
        @include('partials.spokane-map', ['backdrop' => true])
        <div class="wrap">
            <div class="quote-intro">
                @include('partials.availability')
                <h1 class="road-title">Get a Towing Quote in Spokane</h1>
                <p>Enter the pickup and destination, then your name and phone number. See the price here and call to book.</p>
            </div>
            @include('partials.quote-section')
        </div>
    </div>
    <section class="wrap section split quote-info">
        <div class="section-intro">
            <p class="eyebrow">Standard towing</p>
            <h2>What goes into your estimate?</h2>
            <p>We use the driving distance between your pickup and drop-off. A standard tow starts with a ${{ number_format(config('towing.pricing.hook_fee')) }} hook fee plus ${{ number_format(config('towing.pricing.per_mile')) }} per mile, with a ${{ number_format(config('towing.pricing.minimum_charge')) }} minimum before tax.</p>
            <p>Winching, recovery and heavy vehicles need a separate price. Call to confirm the total and arrival time before dispatch.</p>
            <a href="/towing-cost-spokane" class="text-link">See price examples <x-icon name="arrow"/></a>
        </div>
        <div class="quote-support">
            <h3>Not sure where to take your car?</h3>
            <p>Call with your vehicle’s make, model and location. The dispatcher can talk you through destinations or arrange <a href="/roadside-assistance">roadside help</a> where you are.</p>
            <a href="tel:+15097977999" class="button button-call"><x-icon name="phone"/> Call (509) 797-7999</a>
            <button type="button" class="text-link" data-locate hidden><x-icon name="location"/> Find my location</button>
        </div>
    </section>
@endsection
