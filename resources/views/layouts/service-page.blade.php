@extends('layouts.public', ['home' => ! $guide])

@section('title-suffix', ' | Spokane Towing')
@php
    $slug = request()->path();
    $picker = $slug === 'roadside-assistance';
    $label = config("website.services.$slug.0") ?? config("website.guides.$slug");
    $guide = in_array($slug, ['towed-car-spokane', 'abandoned-vehicle-spokane', 'snow-emergency-towing-spokane']);
    $byPhone = !in_array($slug, ['24-hour-towing', 'flatbed-towing', 'towing-cost-spokane']);

    $headline = html_entity_decode($__env->yieldContent('hero-title'));
    $intro = html_entity_decode($__env->yieldContent('hero-subtitle'));
@endphp

@push('schema')
    @unless ($guide)
        @include('partials.schema-service', [
            'serviceType' => $__env->yieldContent('service-type', $label),
            'areas' => ['Spokane', 'Spokane Valley', 'Coeur d’Alene', 'Post Falls'],
        ])
    @endunless
@endpush

@section('main')
    @php
        $crumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Services', 'url' => url('/spokane-towing-services')],
            ['name' => $label, 'url' => url()->current()],
        ];
    @endphp
    @if ($picker)
        @include('partials.assistance', ['kicker' => 'Spokane roadside help', 'defaultIssue' => 'battery'])
        <div class="wrap local-crumb">@include('partials.breadcrumbs')</div>
    @else
        @include('partials.inner-heading')
    @endif
    <div class="wrap section directory-layout service-body">
        <article class="prose">
            @yield('content')
        </article>
        @include('partials.related-services')
    </div>
@endsection
