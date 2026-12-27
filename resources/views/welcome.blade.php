@extends('layouts.public', ['home' => true])

@section('title', 'Spokane Towing | 24/7 Tow Truck & Roadside Assistance')
@section('description', 'Need a tow, jump start, tire change or lockout help in Spokane? Call (509) 797-7999 any time for a price and an arrival estimate. Standard tows start at $200 before tax.')

@push('schema')
    <link rel="me" href="https://mastodon.social/@spokanetowing">
    @include('partials.schema-website')
    @include('partials.schema-faq')
@endpush

@section('main')
    @include('partials.assistance')
    <div class="wrap home-links">
        <a href="/spokane-towing-services">Other towing services <x-icon name="arrow"/></a>
        <a href="/service-areas">Check service areas <x-icon name="arrow"/></a>
        <a href="/accident-towing-spokane">I’ve been in a crash <x-icon name="arrow"/></a>
        <a href="/towed-car-spokane">My car was towed <x-icon name="arrow"/></a>
    </div>
    @include('partials.faq-block')
@endsection
