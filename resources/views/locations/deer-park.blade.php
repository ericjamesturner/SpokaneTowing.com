@extends('layouts.location-page')

@section('title', 'Deer Park Towing | 24/7 Tow Truck & Roadside Assistance')

@section('description', 'Deer Park, WA towing on US-395 & north Spokane County. Emergency towing, roadside assistance & vehicle recovery, open 24/7. Call (509) 797-7999')
@section('city', 'Deer Park, WA')

@section('content')
    <p>On US-395, tell us whether you’re headed toward Spokane or Colville. Give us a nearby junction, the last town you passed or a mile marker.</p>
    <p>In town, a business on Main Street or Crawford Street makes a good meeting point. For a rural pickup, tell us the driveway entrance, gate and road surface so the driver can check access.</p>
    <p>If the vehicle is on a soft shoulder, in mud or in snow, mention it when you call. <a href="/winch-out-recovery">Pulling a vehicle out</a> can need different equipment from a standard tow.</p>
@endsection

@section('nearby')
    <a href="/towing-colville">Colville <x-icon name="arrow"/></a>
    <a href="/towing-airway-heights">Airway Heights <x-icon name="arrow"/></a>
    <a href="/">Spokane <x-icon name="arrow"/></a>
@endsection
