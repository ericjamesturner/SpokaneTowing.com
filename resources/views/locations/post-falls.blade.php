@extends('layouts.location-page')

@section('title', 'Post Falls Towing 24/7 | Tow Truck from $200')

@section('description', 'Need a tow in Post Falls? 24/7 towing & roadside help along I-90 and across Post Falls. $200 minimum, price confirmed before dispatch. Call (509) 797-7999.')
@section('city', 'Post Falls, ID')

@section('content')
    <p>On I-90 between the Washington line and Coeur d’Alene, tell us the last exit you passed and whether you’re traveling east or west.</p>
    <p>If you’re on Seltice Way, Spokane Street or Poleline Road, a business and cross street can be easier than an address. Near the dam or the river, tell us which access lot or entrance you used.</p>
    <p>If the car won’t start or you locked the keys inside, ask for <a href="/roadside-assistance">help where you parked</a>. For a tow, we can also check the price to Liberty Lake or Spokane.</p>
@endsection

@section('nearby')
    <a href="/towing-greenacres">Greenacres <x-icon name="arrow"/></a>
    <a href="/towing-coeur-d-alene">Coeur d’Alene <x-icon name="arrow"/></a>
    <a href="/towing-hayden-id">Hayden <x-icon name="arrow"/></a>
    <a href="/towing-liberty-lake">Liberty Lake <x-icon name="arrow"/></a>
    <a href="/towing-rathdrum">Rathdrum <x-icon name="arrow"/></a>
@endsection
