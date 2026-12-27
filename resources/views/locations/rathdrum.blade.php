@extends('layouts.location-page')

@section('title', 'Rathdrum Towing | 24/7 Tow Truck & Roadside Assistance')

@section('description', 'Rathdrum, ID towing on SR-41 & SR-53. Emergency towing, roadside help & winter recovery across the Rathdrum Prairie, 24/7. Call (509) 797-7999')
@section('city', 'Rathdrum, ID')

@section('content')
    <p>If you’re between towns, tell us which highway you’re on. SR-41 runs toward Post Falls or Spirit Lake. On SR-53, a nearby junction and your direction toward Hauser or Athol will help.</p>
    <p>In town, give us a Main Street business, a school entrance or the nearest park. For a pickup on the prairie, tell us how to find the driveway and whether there’s room for a truck to turn around.</p>
    <p>Tell us if the car is stuck in mud, a snowbank or a roadside ditch. We’ll check the <a href="/winch-out-recovery">recovery</a> price and whether you also need a tow.</p>
@endsection

@section('nearby')
    <a href="/towing-athol">Athol <x-icon name="arrow"/></a>
    <a href="/towing-spirit-lake">Spirit Lake <x-icon name="arrow"/></a>
    <a href="/towing-post-falls">Post Falls <x-icon name="arrow"/></a>
    <a href="/towing-hayden-id">Hayden <x-icon name="arrow"/></a>
@endsection
