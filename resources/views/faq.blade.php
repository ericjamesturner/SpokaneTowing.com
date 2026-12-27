@extends('layouts.public')

@section('title', 'Towing FAQs | Timing, Price & Drop-off | Spokane Towing')
@section('description', 'Find out how soon a truck can reach you, what a standard tow costs and where we can take your car in Spokane. Call (509) 797-7999 any time.')

@push('schema')
    @include('partials.schema-faq')
@endpush

@section('main')
    <div class="wrap faq-heading">
        @include('partials.breadcrumbs', ['crumbs' => [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'FAQs', 'url' => url()->current()],
        ]])
        <h1 class="road-title">Getting a tow <em>in Spokane</em></h1>
    </div>
    @include('partials.faq-block')
    <div class="wrap faq-actions">
        <a class="button button-call" href="tel:+15097977999"><x-icon name="phone"/> Call (509) 797-7999</a>
        <a class="text-link" href="/quote">Get an instant tow quote <x-icon name="arrow"/></a>
    </div>
@endsection
