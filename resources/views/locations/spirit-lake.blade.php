@extends('layouts.location-page')

@section('title', 'Spirit Lake Towing | 24/7 Tow Truck & Roadside Assistance')

@section('description', 'Spirit Lake, ID towing on SR-41. Emergency towing, winter recovery & roadside assistance for town, lake & forest roads, 24/7. Call (509) 797-7999')
@section('city', 'Spirit Lake, ID')

@section('content')
    <p>On SR-41, tell us the last turn you took and whether you’re headed toward Rathdrum or north out of town. On Maine Street, a business name and a cross street are helpful.</p>
    <p>At the lake, tell us which launch or shoreline access you used. Toward Blanchard or Twin Lakes, give us a road name, gate or nearest paved junction.</p>
    <p>If you’re on a forest road, mention the surface, slope and any deep snow. That helps us check whether a truck can reach you and price any <a href="/winch-out-recovery">winching</a>.</p>
@endsection

@section('nearby')
    <a href="/towing-rathdrum">Rathdrum <x-icon name="arrow"/></a>
    <a href="/towing-athol">Athol <x-icon name="arrow"/></a>
    <a href="/towing-sandpoint">Sandpoint <x-icon name="arrow"/></a>
@endsection
