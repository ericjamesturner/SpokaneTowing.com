@extends('layouts.location-page')

@section('title', 'Liberty Lake Towing 24/7 | Tow Truck from $200')

@section('description', 'Need a tow in Liberty Lake or on I-90 near the state line? 24/7 towing & roadside help. $200 minimum, price confirmed before dispatch. Call (509) 797-7999.')
@section('city', 'Liberty Lake, WA')

@section('content')
    <p>Near the state line? Tell us which side of the border you’re on, your direction on I-90 and whether you’ve passed the Liberty Lake exit.</p>
    <p>A business name on Appleway or a nearby intersection in town works too. For Liberty Lake Regional Park, tell us the entrance or parking area, especially if a gate limits access.</p>
    <p>We can arrange a tow toward Spokane Valley or into <a href="/towing-post-falls">Post Falls</a>. If a <a href="/accident-towing-spokane">crash</a> left the car unable to roll, mention it when you call.</p>
@endsection

@section('nearby')
    <a href="/towing-greenacres">Greenacres <x-icon name="arrow"/></a>
    <a href="/towing-spokane-valley">Spokane Valley <x-icon name="arrow"/></a>
    <a href="/towing-post-falls">Post Falls <x-icon name="arrow"/></a>
@endsection
