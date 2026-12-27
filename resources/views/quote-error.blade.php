@extends('layouts.public', ['private' => true])

@section('title', 'Check Your Towing Route | Spokane Towing')
@section('description', 'Check your locations or call for a towing estimate.')

@section('main')
    <div class="quote-start quote-retry">
        <div class="wrap">
            <div class="quote-intro">
                <h1>We couldn’t calculate your quote</h1>
                <p role="alert">{{ session('error', 'Check your pickup and drop-off locations or call for an estimate.') }}</p>
                <a class="button button-call" href="tel:+15097977999"><x-icon name="phone"/> Call (509) 797-7999</a>
            </div>
            @include('partials.quote-section')
        </div>
    </div>
    <div class="wrap retry-help">
        <button class="text-link" type="button" data-locate hidden><x-icon name="location"/> Find my location</button>
        <a href="/service-areas" class="text-link">Check service areas <x-icon name="arrow"/></a>
    </div>
@endsection
