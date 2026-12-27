@extends('layouts.service-page')

@section('title', 'Spokane Roadside Assistance | 24/7 Jump Starts & Lockouts')
@section('description', 'Spokane roadside assistance 24/7 for dead batteries, flat tires, locked keys and fuel delivery. Call (509) 797-7999 for the price and wait where you are.')

@section('service-type', 'Roadside Assistance')
@section('hero-title', 'Spokane roadside assistance')
@section('hero-subtitle', 'Get a jump start, a tire change, an unlock or fuel where you are. Call with your location for a price and wait time.')

@section('content')
    <h2>Can someone fix it where I am?</h2>
    <p>Often, yes. Tell us what happened and where the car is. We’ll check the cost of that service first. The $200 minimum shown for car towing is for a different job.</p>
    <h3><a href="/battery-jump-start">My car won’t start</a></h3>
    <p>If you left the lights on or hear a click when you turn the key, a technician can bring a jump pack. Tell us your make and model.</p>
    <h3><a href="/lockout-flat-tire#flat-tire">I have a flat</a></h3>
    <p>A technician can fit your spare. If it’s missing or damaged, we can quote a trip to a tire shop.</p>
    <h3><a href="/lockout-flat-tire">My keys are inside</a></h3>
    <p>Give us the year, make and model so we can check the right entry tools. If a person or animal is in immediate danger, call <a href="tel:911">911</a>.</p>
    <h3 id="fuel-delivery">I ran out of gas</h3>
    <p>Tell us your fuel type and location. On the highway, include your direction and nearest exit. We’ll confirm the delivery charge and fuel cost over the phone.</p>
    <h3><a href="/winch-out-recovery">I’m stuck in snow or mud</a></h3>
    <p>Let us know how far you are from pavement and whether all four wheels are still on the ground. That helps us work out what equipment can reach you.</p>
@endsection
