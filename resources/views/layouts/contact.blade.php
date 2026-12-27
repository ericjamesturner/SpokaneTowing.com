@extends('layouts.public', ['livewire' => true])

@section('title', $title)
@section('description', $description)

@section('main')
    <div class="wrap">
        <div class="form-crumb">
            @include('partials.breadcrumbs', ['crumbs' => [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'Contact', 'url' => url()->current()],
            ]])
        </div>
        <div class="form-layout">
            <section class="form-intro">
                @include('partials.availability')
                <h1 class="road-title">Contact <em>Spokane Towing</em></h1>
                <p>Need help now? Call with your location for a price and wait time. Sending a message won’t dispatch a driver.</p>
                <a class="button button-call" href="tel:+15097977999"><x-icon name="phone"/> Call (509) 797-7999</a>
                <button class="text-link" type="button" data-locate hidden><x-icon name="location"/> Find my location</button>
            </section>
            {{ $slot }}
        </div>
    </div>
@endsection
