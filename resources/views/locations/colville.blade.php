@extends('layouts.location-page')

@section('title', 'Colville Towing 24/7 | Stevens County Tow Truck from $200')

@section('description', 'Need a tow in Colville or Stevens County? 24/7 towing, roadside help & long-distance tows to Spokane. $200 minimum, price confirmed before dispatch. Call (509) 797-7999.')
@section('city', 'Colville, WA')

@section('content')
    <p>On US-395 or SR-20, tell us your direction of travel and the nearest junction, landmark or mile marker. A business name works for downtown Colville.</p>
    <p>If you’re on a forest or logging road in Stevens County, give us the road number, nearest paved turn and any gates or snow. We’ll check access before arranging <a href="/winch-out-recovery">recovery</a>.</p>
    <p>Need the car taken as far as Spokane? Ask for the <a href="/long-distance-towing">full trip price</a> and give us the shop name if you know it.</p>
@endsection

@section('nearby')
    <a href="/towing-deer-park">Deer Park <x-icon name="arrow"/></a>
    <a href="/towing-sandpoint">Sandpoint <x-icon name="arrow"/></a>
    <a href="/">Spokane <x-icon name="arrow"/></a>
@endsection
