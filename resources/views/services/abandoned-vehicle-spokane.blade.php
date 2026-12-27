@extends('layouts.service-page')

@section('title', 'Abandoned Vehicle in Spokane? Who to Call & How to Get It Moved')
@section('description', 'Report a vehicle left on a Spokane street through 311 or use SVexpress in Spokane Valley. Find contact numbers and guidance for private property.')

@section('service-type', 'Abandoned Vehicle Removal')
@section('hero-title', 'Report an abandoned vehicle')
@section('hero-subtitle', 'For a car left on a public street, contact the city where it’s parked. Give the nearest address, vehicle description, plate if visible and how long it’s been there.')

@section('guide-actions')
<div class="guide-actions">
        <a href="https://myspokane311.my.site.com/citizen/s/" class="button button-ink">Report to Spokane 311 <x-icon name="arrow"/></a>
        <a href="https://www.spokanevalleywa.gov/443/SVexpress---Report-a-Concern" class="button button-ghost">Report in Spokane Valley <x-icon name="arrow"/></a>
    </div>
@endsection

@section('content')
    <h2>On a Spokane city street</h2>
    <p>File a parking complaint through <a href="https://myspokane311.my.site.com/citizen/s/">Spokane 311</a> or call <a href="tel:311">311</a>. If the short number doesn’t work, call <a href="tel:+15097552489">(509) 755-2489</a>.</p>
    <p>Outside paid parking areas, Spokane generally limits passenger vehicles to 72 continuous hours on the same side of a block. The limit for RVs, boats and trailers is 24 hours. Posted restrictions can be shorter. Check the <a href="https://my.spokanecity.org/news/stories/2026/11/10/think-the-vehicle-in-front-of-your-house-is-abandoned/">city’s reporting instructions</a> and <a href="https://my.spokanecity.org/smc/?Section=16A.05.310">parking code</a>. The city decides what action to take.</p>
    <h3>In Spokane Valley</h3>
    <p>Use <a href="https://www.spokanevalleywa.gov/443/SVexpress---Report-a-Concern">SVexpress</a> to report a concern or call <a href="tel:+15094562233">Crime Check at (509) 456-2233</a> for a non-emergency. If a vehicle poses an immediate danger, call <a href="tel:911">911</a>.</p>
    <h2>On private property</h2>
    <p>Contact the property manager or owner. If you’re authorized to arrange an impound, ask a registered tow truck operator to confirm the property type, timing, signs and written authorization needed. Washington has different requirements for residential property and business lots.</p>
    <p class="sources">Check <a href="https://app.leg.wa.gov/RCW/default.aspx?cite=46.55.070">posting requirements</a>, <a href="https://app.leg.wa.gov/RCW/default.aspx?cite=46.55.080">impound authorization</a> and the <a href="https://dol.wa.gov/vehicles-and-boats/vehicles/vehicle-registration/vehicle-title/abandoned-vehicles">Department of Licensing’s abandoned vehicle guidance</a>.</p>
    <h3>Is it your own car?</h3>
    <p>If it won’t start and needs to move, call <a href="tel:+15097977999">(509) 797-7999</a> for a <a href="/battery-jump-start">jump start</a> or a <a href="/quote">tow estimate</a>.</p>
@endsection
