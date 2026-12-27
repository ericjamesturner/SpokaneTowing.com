@extends('layouts.public', ['private' => true, 'livewire' => true])

@section('title', $title)
@section('description', $description)

@section('main')
    <div class="wrap booking-layout">{{ $slot }}</div>
@endsection
