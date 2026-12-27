@extends('layouts.service-page')

@section('title', 'Spokane Snow Parking Rules & What to Do If Your Car Is Stuck')
@section('description', 'Stuck in snow? Call for a winch-out. Find Spokane snow parking rules, overnight restrictions and who to call if your vehicle was moved during plowing.')

@section('service-type', 'Winter Vehicle Recovery and Towing')
@section('hero-title', 'Stuck or towed after snow?')
@section('hero-subtitle', 'If your car is stuck, call for a winch-out price. If it’s gone after a plow came through, check with the city where you parked. Call 911 for a crash or immediate danger.')

@section('guide-actions')
<div class="guide-actions">
        <a class="button button-call" href="tel:+15097977999"><x-icon name="phone"/> Call for a winch-out</a>
        <a class="button button-ghost" href="/towed-car-spokane">Find a towed car <x-icon name="arrow"/></a>
    </div>
@endsection

@section('content')
    <h2>Car missing after plowing?</h2>
    <p>Call <a href="tel:311">311</a> within the City of Spokane or <a href="tel:+15097552489">(509) 755-2489</a> if the short code doesn’t connect. In Spokane Valley call <a href="tel:+15094562233">Crime Check at (509) 456-2233</a>. Have your license plate and parking location ready. Here’s <a href="/towed-car-spokane">how to locate the yard and get the car back</a>.</p>
    <h2>Snow parking in Spokane</h2>
    <ul>
        <li><strong>Residential streets.</strong> From November 15 through March 15, the city asks residents to park on the odd-numbered side to leave room for plows. Follow posted restrictions.</li>
        <li><strong>Downtown.</strong> During announced snow parking restrictions, keep affected on-street spaces clear from midnight to 6 a.m. Cars left there can be towed. Check the <a href="https://my.spokanecity.org/streets/maintenance/snow-removal/">city’s snow removal page</a> for boundaries and notices.</li>
    </ul>
    <p>For other areas, check <a href="https://www.spokanevalleywa.gov/322/Snow-Removal">Spokane Valley plow routes</a> or <a href="https://www.spokanecounty.gov/882/Winter-Roads-Maintenance">Spokane County winter road updates</a>. For state roads, check <a href="https://wsdot.com/travel/real-time/map/">WSDOT travel conditions</a>.</p>
    <h2>Need help getting out?</h2>
    <p>Tell us the nearest road, roughly how far you slid and what kind of vehicle you’re in. We’ll check access and the cost of a <a href="/winch-out-recovery">winch-out</a>. If the car needs transport too, tell us your preferred shop.</p>
    <button class="text-link" type="button" data-locate hidden><x-icon name="location"/> Find my location</button>
@endsection
