@extends('layouts.location-page')

@section('title', 'Airway Heights Towing | 24/7 Emergency Tow Truck Service')

@section('description', 'Airway Heights, WA towing near Fairchild AFB & Northern Quest. Emergency towing, roadside assistance & recovery, open 24/7. Call (509) 797-7999')
@section('city', 'Airway Heights, WA')

@section('content')
    <p>On US-2, give us your direction and the nearest intersection. Hayford Road, Craig Road or the name of a nearby business will help us find the right stretch.</p>
    <p>If you’re at Northern Quest, tell us the entrance, lot or garage level and what you drive. For help near Fairchild Air Force Base, tell us which gate or civilian access road is closest so we can check access.</p>
    <p>At home or in a parking lot, a <a href="/battery-jump-start">jump start</a> or <a href="/lockout-flat-tire">tire change</a> may be all you need. Let us know if you need the car taken into Spokane or to a shop on the West Plains.</p>
@endsection

@section('nearby')
    <a href="/towing-medical-lake">Medical Lake <x-icon name="arrow"/></a>
    <a href="/towing-cheney">Cheney <x-icon name="arrow"/></a>
    <a href="/">Spokane <x-icon name="arrow"/></a>
@endsection
