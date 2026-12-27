@extends('layouts.location-page')

@section('title', 'Coeur d\'Alene Towing 24/7 | Tow Truck from $200')

@section('description', 'Need a tow in Coeur d\'Alene? 24/7 towing & roadside help on I-90 and across CDA. $200 minimum, price confirmed before dispatch. Call (509) 797-7999 now.')
@section('city', 'Coeur d\'Alene, ID')

@section('content')
    <p>Near downtown CDA? Tell us the nearest cross street on Sherman Avenue, the hotel entrance or your parking lot. At North Idaho College or the waterfront, include a building or lot name.</p>
    <p>On I-90, give us your direction and the last exit you passed. If you’re on US-95 or Government Way, a nearby store or intersection works.</p>
    <p>Ask for a tow to a local mechanic, a dealership in Post Falls or a shop across the Washington line. For a vehicle that needs all four wheels on the deck, ask about a <a href="/flatbed-towing">flatbed</a>.</p>
@endsection

@section('nearby')
    <a href="/towing-athol">Athol <x-icon name="arrow"/></a>
    <a href="/towing-post-falls">Post Falls <x-icon name="arrow"/></a>
    <a href="/towing-hayden-id">Hayden <x-icon name="arrow"/></a>
    <a href="/towing-spokane-valley">Spokane Valley <x-icon name="arrow"/></a>
@endsection
