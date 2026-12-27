@extends('layouts.public', ['home' => true])

@section('title-suffix', ' | Spokane Towing')

@php
    $area = collect(config('website.areas'))->collapse()[request()->path()];
    $city = $area[0];
    $headline = $city.' towing';
    $intro = '24-hour towing and roadside help in '.$city.'. '.$area[1];
    $map = str_replace('towing-', '', request()->path());
@endphp

@push('schema')
    @include('partials.schema-service', ['serviceType' => 'Towing', 'areas' => [html_entity_decode($__env->yieldContent('city'))]])
@endpush

@section('main')
    @include('partials.assistance')
    <div class="wrap local-crumb">
        @include('partials.breadcrumbs', [
            'crumbs' => [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Service areas', 'url' => url('/service-areas')],
                ['name' => $city, 'url' => url()->current()],
            ],
        ])
    </div>
    <div class="wrap section directory-layout service-body">
        <article class="prose">
            <h2>Where in {{ $city }} are you?</h2>
            @yield('content')
            <button class="text-link" type="button" data-locate hidden><x-icon name="location"/> Find my location</button>
            <h2>Nearby service areas</h2>
            <div class="nearby">
                @yield('nearby')
                <a href="/service-areas">All service areas <x-icon name="arrow"/></a>
            </div>
        </article>
        @include('partials.related-services')
    </div>
@endsection
