@extends('layouts.public', ['home' => true])

@section('title', 'Spokane Towing Services | 24/7 Tow Truck in Spokane, WA')
@section('description', 'Spokane towing services 24/7 across I-90, US-395, US-2 and local neighborhoods. Get a price before dispatch. Call (509) 797-7999.')

@push('schema')
    @include('partials.schema-faq')
@endpush

@section('main')
    @include('partials.assistance', ['headline' => 'Spokane towing services', 'kicker' => 'Towing & roadside help'])
    <div class="wrap local-crumb">
        @include('partials.breadcrumbs', ['crumbs' => [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Services', 'url' => url()->current()],
        ]])
    </div>

    <section class="wrap section service-index">
        <div>
            <h2>All towing and roadside services</h2>
        </div>
        <div class="directory-list">
            @foreach (config('website.services') as $path => [$name, $description])
                <a href="/{{ $path }}">
                    <h3>{{ $name }}</h3>
                    <p>{{ $description }}</p>
                    <x-icon name="arrow"/>
                </a>
            @endforeach
            <a href="/towing-cost-spokane">
                <h3>Towing prices</h3>
                <p>Check what a 5, 15 or 30-mile tow would cost.</p>
                <x-icon name="arrow"/>
            </a>
        </div>
        <div class="guide-links">
            <a href="/towed-car-spokane">Find a towed car <x-icon name="arrow"/></a>
            <a href="/abandoned-vehicle-spokane">Abandoned vehicles <x-icon name="arrow"/></a>
            <a href="/snow-emergency-towing-spokane">Snow parking &amp; recovery <x-icon name="arrow"/></a>
        </div>
    </section>
    @include('partials.coverage-area')
    @include('partials.faq-block')
@endsection
