@extends('layouts.service-page')

@section('title', 'Car Towed in Spokane? How to Find It & Get It Back')
@section('description', 'Car missing in the City of Spokane? Call 311. In Spokane Valley call (509) 456-2233. Find the impound yard and check what you need to get your car back.')

@section('service-type', 'Towed Vehicle Help')
@section('hero-title', 'Where did they tow my car?')
@section('hero-subtitle', 'Start with the non-emergency line for the place you parked. Have the plate, make, color and last location handy. Spokane Towing doesn’t run an impound yard.')

@section('guide-actions')
@include('partials.local-numbers')
@endsection

@section('content')
    <h2>Find the tow yard</h2>
    <p>Within the City of Spokane, <a href="https://my.spokanecity.org/news/releases/2026/10/27/call-311-for-non-emergency-help-in-city-of-spokane-limits/">call 311 for non-emergencies</a>. If 311 doesn’t connect or you’re calling from outside city limits, dial <a href="tel:+15097552489">(509) 755-2489</a>. In <a href="https://www.spokanevalleywa.gov/524/Helpful-Links-and-Notable-Numbers">Spokane Valley</a>, call Crime Check at <a href="tel:+15094562233">(509) 456-2233</a>.</p>
    <p>Ask which company has the car and whether there’s a hold. If you parked on private property, check the sign at the entrance and ask the manager. If there’s no record of a tow, tell the non-emergency operator that the vehicle may have been stolen.</p>
    <p>Washington tow operators must <a href="https://app.leg.wa.gov/RCW/default.aspx?cite=46.55.100">notify law enforcement of impounds</a>. The <a href="https://wsp.wa.gov/i-want-to/frequently-asked-questions/">State Patrol</a> recommends starting with local law enforcement to identify the tow company.</p>
    <h2>Before you go to the yard</h2>
    <ul>
        <li>Confirm the release address, hours and whether you need approval from the agency that ordered the tow.</li>
        <li>Ask what photo ID, proof of ownership or written authorization to bring.</li>
        <li>Get the total through your pickup time, including storage, and check payment options. Storage charges can keep adding up.</li>
    </ul>
    <h3>If you only need your belongings</h3>
    <p>Ask the yard about access and a personal belongings storage request before the auction. <a href="https://app.leg.wa.gov/RCW/default.aspx?cite=46.55.110">Washington’s impound notice law</a> explains when free storage for up to 30 days applies.</p>
    <h3>To contest a tow</h3>
    <p>Ask for the hearing form immediately and keep your receipt. Contact the court on the notice the same day. Under <a href="https://app.leg.wa.gov/RCW/default.aspx?cite=46.55.120">Washington’s impound hearing rules</a>, deadlines can be as short as 10 days, with an earlier cutoff before auction. For qualifying city impounds, check <a href="https://my.spokanecity.org/courts/municipal-court/towing-and-impounds/">Spokane Municipal Court’s filing instructions</a>. Filing a request doesn’t release the car.</p>
    <h3>Car released but won’t run?</h3>
    <p>Once the yard clears it for pickup, we can arrange a <a href="/24-hour-towing">tow to your home or shop</a>. Call <a href="tel:+15097977999">(509) 797-7999</a> with the release location and hours.</p>
@endsection
