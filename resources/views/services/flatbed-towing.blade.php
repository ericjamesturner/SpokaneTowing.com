@extends('layouts.service-page')

@section('title', 'Flatbed Towing Spokane, WA | AWD, Exotic & Damaged Cars')

@section('description', 'Flatbed towing in Spokane for luxury, exotic, low-clearance & damaged cars. No wheels touch the road, available 24/7 for you. Call (509) 797-7999')

@section('hero-title', 'Flatbed Towing in Spokane, WA')

@section('hero-subtitle', 'Safe, secure flatbed transport for your vehicle. Perfect for luxury cars, low-clearance vehicles, and damaged automobiles.')

@section('content')
<h2 class="text-3xl font-bold mb-8">Premium Flatbed Towing Services</h2>

<div class="prose prose-invert prose-lg max-w-none mb-12 prose-headings:text-white prose-p:text-gray-300 prose-li:text-gray-300 prose-strong:text-white">
    <p>When your vehicle needs the safest possible transport, flatbed towing is the gold standard. Flatbed tows are arranged throughout Spokane, WA and the surrounding area. On a flatbed, your vehicle rides on the truck's deck, so no wheels touch the road. Need a regular tow instead? Start at the <a href="/" class="text-red-500 hover:underline">Spokane towing</a> home page, or compare every option on the <a href="/spokane-towing-services" class="text-red-500 hover:underline">towing services hub</a>.</p>
    
    <h3 class="text-2xl font-semibold mt-8 mb-4">Our Flatbed Towing Services Include:</h3>
    <ul class="space-y-2">
        <li>Luxury vehicle transport</li>
        <li>Classic and vintage car towing</li>
        <li>Low-clearance vehicle transport</li>
        <li>Motorcycle towing</li>
        <li>Accident vehicle recovery</li>
        <li>Long-distance flatbed transport</li>
        <li>Exotic car towing</li>
        <li>All-wheel drive vehicle transport</li>
    </ul>

    <h3 class="text-2xl font-semibold mt-8 mb-4">Benefits of Flatbed Towing:</h3>
    <ul class="space-y-2">
        <li><strong>Maximum Protection:</strong> Your vehicle never touches the ground during transport</li>
        <li><strong>Prevents Damage:</strong> No wear on tires, transmission, or drivetrain</li>
        <li><strong>All-Weather Safe:</strong> Secure transport regardless of road conditions</li>
        <li><strong>Versatile:</strong> Can transport vehicles that can't be towed conventionally</li>
        <li><strong>Professional Loading:</strong> Experienced operators use proper tie-down techniques</li>
    </ul>

    <h3 class="text-2xl font-semibold mt-8 mb-4">Why Call Us for a Flatbed?</h3>
    <ul class="space-y-2">
        <li><strong>Right Truck the First Time:</strong> Tell dispatch what you drive and a flatbed is sent when your vehicle needs one</li>
        <li><strong>Careful Handling:</strong> Local tow drivers who load and strap down vehicles the right way</li>
        <li><strong>Available 24/7:</strong> Estimated arrival time and price given on the call, before dispatch</li>
        <li><strong>Competitive Rates:</strong> Fair pricing for premium flatbed service</li>
        <li><strong>Local Partner Drivers:</strong> Familiar with Spokane roads and traffic patterns</li>
    </ul>

    <h3 class="text-2xl font-semibold mt-8 mb-4">When to Choose Flatbed Towing:</h3>
    <ul class="space-y-2">
        <li>Luxury or exotic vehicles</li>
        <li>All-wheel or four-wheel drive vehicles</li>
        <li>Vehicles with transmission problems</li>
        <li>Low-clearance sports cars</li>
        <li>Motorcycles and ATVs</li>
        <li>Severely damaged vehicles</li>
        <li>Long-distance transport</li>
    </ul>

    <h3 class="text-2xl font-semibold mt-8 mb-4">Flatbed Tows Around Spokane &amp; Spokane Valley</h3>
    <p>Most flatbed calls here come from a few familiar situations:</p>
    <ul class="space-y-2">
        <li><strong>Freeway breakdowns:</strong> an AWD SUV or a car with a failed transmission stuck on the I-90 shoulder through downtown, or between the Division St interchange and Spokane Valley. Pull as far right as you safely can, turn on your hazards and give dispatch the nearest exit or mile marker.</li>
        <li><strong>North Spokane:</strong> breakdowns on Division St (US-2 / US-395) toward Northtown and Wandermere, on Market St through Hillyard, or on Trent Ave (SR-290) heading east toward Spokane Valley.</li>
        <li><strong>Low-clearance cars downtown:</strong> sports and lowered cars in tight downtown parking garages near Riverfront Park, where a flatbed with a low loading angle is the safer choice.</li>
        <li><strong>Winter slide-offs:</strong> AWD cars that slid into a curb or ditch on the steep South Hill grades, or on US-2 west toward Spokane International Airport and Airway Heights.</li>
        <li><strong>Spokane Valley:</strong> cars headed to a dealership or body shop along Sprague Ave, or broken down on I-90 between Argonne and Barker. See <a href="/towing-spokane-valley" class="text-red-500 hover:underline">Spokane Valley towing</a>.</li>
    </ul>

    <p class="mt-8">Call (509) 797-7999 when your vehicle needs a flatbed. You'll get the price on the phone before a truck is sent, and the tow is handled by local drivers who know proper loading and tie-down.</p>
</div>

<!-- CTA Box -->
<div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-8 text-center relative overflow-hidden">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="relative">
        <h3 class="text-2xl font-bold mb-4 text-white">Need Safe Flatbed Towing?</h3>
        <p class="mb-6 text-white/90">Protect your investment with professional flatbed transport</p>
        <a href="tel:+15097977999" class="bg-white text-orange-600 px-8 py-4 rounded-xl hover:bg-gray-100 transition font-bold text-lg inline-block shadow-lg">
            Call (509) 797-7999
        </a>
    </div>
</div>
@endsection

@section('extra-sections')
@include('partials.coverage-area', ['title' => 'Flatbed Towing Service Coverage', 'description' => 'Professional flatbed towing available throughout the Spokane area:'])
@endsection