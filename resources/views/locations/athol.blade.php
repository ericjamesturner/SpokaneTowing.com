@extends('layouts.location-page')

@section('title', 'Athol Towing | 24/7 Tow Truck & Roadside Assistance')

@section('description', 'Athol, ID towing on US-95 & SR-54 near Silverwood & Farragut State Park. Emergency towing, RV towing & roadside help 24/7. Call (509) 797-7999')
@section('city', 'Athol, ID')

@section('content')
    <p>If you’re on US-95, tell us whether you’re headed toward Hayden or Sandpoint. At Silverwood or Boulder Beach, give us the lot, row and nearest landmark if you know them.</p>
    <p>On SR-54 toward Farragut State Park or Bayview, give us your turnoff, campground, trailhead or boat launch. Mention a trailer or RV so we can check <a href="/heavy-duty-towing">truck size</a>.</p>
    <p>If the car won’t start after a day at the park, ask about a <a href="/battery-jump-start">jump start</a>. If you’re off pavement, tell us how far you are from a road a truck can use.</p>
@endsection

@section('nearby')
    <a href="/towing-rathdrum">Rathdrum <x-icon name="arrow"/></a>
    <a href="/towing-hayden-id">Hayden <x-icon name="arrow"/></a>
    <a href="/towing-sandpoint">Sandpoint <x-icon name="arrow"/></a>
    <a href="/towing-spirit-lake">Spirit Lake <x-icon name="arrow"/></a>
@endsection
