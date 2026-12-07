@extends('layouts.service-page')

@section('title', 'Car Lockout & Flat Tire Help Spokane 24/7 | Price Before Dispatch')

@section('description', 'Locked out or got a flat in Spokane? One call gets a local roadside tech for car unlocks & tire changes, 24/7. No membership, price confirmed first. Call (509) 797-7999.')

@section('hero-title', 'Car Lockout & Flat Tire Service in Spokane')

@section('hero-subtitle', 'Locked out or have a flat tire? One call connects you with a local roadside tech, 24/7, with the price confirmed before anyone is sent.')

@section('content')
<h2 class="text-3xl font-bold mb-8">Professional Lockout & Flat Tire Services</h2>

<div class="prose prose-invert prose-lg max-w-none mb-12 prose-headings:text-white prose-p:text-gray-300 prose-li:text-gray-300 prose-strong:text-white">
    <p>Getting locked out of your car or dealing with a flat tire can happen to anyone at any time. When you're stranded in Spokane, WA, you need reliable roadside assistance that responds quickly and gets the job done right. Spokane Towing connects you with licensed and insured local operators for car lockouts and flat tires throughout the greater Spokane area.</p>
    
    <h3 class="text-2xl font-semibold mt-8 mb-4">Our Lockout Services Include:</h3>
    <ul class="space-y-2">
        <li>Emergency car lockout assistance</li>
        <li>Key extraction from locked vehicles</li>
        <li>Trunk lockout service</li>
        <li>Ignition key issues</li>
        <li>Safe, damage-free entry methods</li>
        <li>All vehicle makes and models</li>
    </ul>

    <h3 class="text-2xl font-semibold mt-8 mb-4">Our Flat Tire & Mobile Tire Services Include:</h3>
    <ul class="space-y-2">
        <li>Tire changing and replacement</li>
        <li>Spare tire installation</li>
        <li>Tire repair when possible</li>
        <li>Emergency tire service</li>
        <li>Roadside tire assistance</li>
        <li>Mobile tire service: a roadside tech comes to you, wherever you're parked</li>
    </ul>

    <h4 class="text-xl font-semibold mt-6 mb-3">Flat Tire With No Spare?</h4>
    <p>More and more newer cars ship without a spare tire — just a sealant kit that can't fix a sidewall or a blowout. If you have a flat and no spare, a <a href="/flatbed-towing">flatbed</a> can take your car to the tire shop of your choice, so you're not stuck waiting on a mobile repair that can't happen. Tell dispatch you have no spare when you call so the right truck is sent the first time.</p>

    <h3 class="text-2xl font-semibold mt-8 mb-4">Why Choose Spokane Towing for Lockouts & Flat Tires?</h3>
    <ul class="space-y-2">
        <li><strong>Price Before Dispatch:</strong> You hear the cost before anyone is sent, with no membership needed</li>
        <li><strong>24/7 Availability:</strong> Emergency assistance any time of day or night</li>
        <li><strong>Damage-Free Entry:</strong> Local lockout techs use proper car-opening tools, not coat hangers</li>
        <li><strong>Licensed & Insured Operators:</strong> Work is done by licensed and insured local operators</li>
        <li><strong>All Vehicle Types:</strong> Cars, trucks, SUVs, and commercial vehicles</li>
        <li><strong>Fair Pricing:</strong> Transparent rates with no hidden fees</li>
    </ul>

    <h3 class="text-2xl font-semibold mt-8 mb-4">Where Spokane Drivers Get Locked Out or Get a Flat</h3>
    <ul class="space-y-2">
        <li><strong>Downtown Spokane:</strong> keys locked in the car in a parking garage or at a street meter near Riverfront Park and the Spokane Arena. Tell dispatch the garage name and level.</li>
        <li><strong>Gonzaga &amp; the Logan neighborhood:</strong> student and visitor lockouts on campus-area streets and lots.</li>
        <li><strong>Spokane International Airport:</strong> a dead key fob or a flat in airport parking after a trip. Give the lot name and row.</li>
        <li><strong>Shopping lots:</strong> Northtown Mall on Division St in North Spokane, and the Spokane Valley Mall and Sprague Ave stores in Spokane Valley.</li>
        <li><strong>Pothole flats:</strong> common in late winter and spring on Division St, on the older streets of the South Hill and Hillyard, and on the I-90 ramps. On the freeway, get fully onto the shoulder or take the next exit before you stop; if you're in a live lane or feel unsafe, call 911 first.</li>
        <li><strong>Neighborhood driveways:</strong> Browne's Addition, the South Hill, North Spokane and Spokane Valley, any time of day or night.</li>
    </ul>

    <p class="mt-8">Don't let a lockout or flat tire ruin your day. Call (509) 797-7999 and we'll connect you with a local roadside tech who can unlock your car or change a flat tire. We serve all areas of Spokane, Spokane Valley, and surrounding communities.</p>
</div>

<!-- CTA Box -->
<div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-8 text-center relative overflow-hidden">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="relative">
        <h3 class="text-2xl font-bold mb-4 text-white">Locked Out or Have a Flat Tire?</h3>
        <p class="mb-6 text-white/90">Get fast, professional assistance - we're available 24/7</p>
        <a href="tel:+15097977999" class="bg-white text-orange-600 px-8 py-4 rounded-xl hover:bg-gray-100 transition font-bold text-lg inline-block shadow-lg">
            Call (509) 797-7999
        </a>
    </div>
</div>
@endsection

@section('extra-sections')
@include('partials.coverage-area', ['title' => 'Lockout & Flat Tire Service Coverage Area', 'description' => 'We provide emergency lockout and flat tire services throughout the greater Spokane area, including:'])
@endsection