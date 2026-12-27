@extends('layouts.public', ['private' => true])

@section('title', 'Message Submitted | Spokane Towing')
@section('description', 'Contact Spokane Towing for immediate roadside help by phone.')

@section('main')
    <section class="wrap confirmation">
        <x-icon name="check" class="success"/>
        <h1>Thanks for your message.</h1>
        <p>If you need a tow or roadside help now, call us. Sending a message doesn’t dispatch a driver.</p>
        @include('partials.confirmation-actions')
    </section>
@endsection
