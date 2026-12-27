@extends('layouts.public')

@section('title', 'Towing Service Areas | Spokane, Spokane Valley & North Idaho')
@section('description', 'Towing across Spokane County, the West Plains and North Idaho, including Spokane Valley, Cheney, Deer Park, Coeur d’Alene and Post Falls. Call (509) 797-7999.')

@section('main')
    <section class="directory-heading has-art">
        <div class="wrap">
            <div>
                @include('partials.breadcrumbs', ['crumbs' => [
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Service areas', 'url' => url()->current()],
                ]])
                <h1 class="road-title">Towing <em>service areas</em></h1>
                <p>Find a tow or roadside assistance in Spokane, across eastern Washington and in North Idaho.</p>
                @include('partials.directory-search', ['placeholder' => 'Search by city, road or landmark'])
            </div>
            @include('partials.spokane-map')
        </div>
    </section>
    <div class="wrap section directory-layout">
        <div>
            <div id="directory-items">
                @foreach (config('website.areas') as $region => $cities)
                    <section class="directory-group">
                        <h2>{{ $region }}</h2>
                        <div class="directory-list">
                            @foreach ($cities as $path => [$city, $description])
                                <a href="/{{ $path }}">
                                    <h3>{{ $city }}</h3>
                                    <p>{{ $description }}</p>
                                    <x-icon name="arrow"/>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endforeach
                <p class="no-results" hidden>Can’t find your location? Try another town or <a href="tel:+15097977999">call to check availability</a>.</p>
            </div>
            <section class="highways">
                <h2>Highway coverage</h2>
                <p>We arrange tows on I-90, US-2, US-95, US-195, US-395 and SR-902. If you’re between towns, give the dispatcher your highway, direction of travel and nearest exit or mile marker.</p>
                <button class="text-link" type="button" data-locate hidden><x-icon name="location"/> Find my location</button>
            </section>
        </div>
        @include('partials.dispatch-card', [
            'cardTitle' => 'Outside town?',
            'cardText' => 'Call with your nearest landmark. We’ll check coverage and give you a price before dispatch.',
        ])
    </div>
@endsection
