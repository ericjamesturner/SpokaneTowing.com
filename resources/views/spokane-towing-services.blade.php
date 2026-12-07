<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Spokane Towing Services | 24/7 Tow Truck in Spokane, WA</title>
    <meta name="description" content="Spokane towing services 24/7 across I-90, US-395, US-2 & every neighborhood. $200 min, price before dispatch. Call (509) 797-7999.">

    <link rel="canonical" href="{{ url('/spokane-towing-services') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/spokane-towing-services') }}">
    <meta property="og:title" content="Spokane Towing Services | 24/7 Tow Truck in Spokane, WA">
    <meta property="og:description" content="Spokane towing services 24/7 across I-90, US-395, US-2 & every neighborhood. $200 min, price before dispatch. Call (509) 797-7999.">
    <meta property="og:image" content="{{ url('/images/og-image.jpg') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Spokane Towing Services | 24/7 Tow Truck in Spokane, WA">
    <meta name="twitter:description" content="Spokane towing services 24/7 across I-90, US-395, US-2 & every neighborhood. $200 min, price before dispatch. Call (509) 797-7999.">
    <meta name="twitter:image" content="{{ url('/images/og-image.jpg') }}">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @include('partials.fonts')
    @vite(['resources/css/website.css', 'resources/js/app.js'])

    <!-- Schema.org Structured Data -->
    @include('partials.schema-organization')

    <script type="application/ld+json">
    {!! json_encode([
        "@@context" => "https://schema.org",
        "@@type" => "FAQPage",
        "mainEntity" => [
            [
                "@@type" => "Question",
                "name" => "How much do Spokane towing services cost?",
                "acceptedAnswer" => [
                    "@@type" => "Answer",
                    "text" => "Rates are a $140 hook fee plus $6 per mile, with a $200 minimum. Transparent pricing, no hidden fees. Call for a quote or use the online calculator. See the full Spokane towing cost breakdown."
                ]
            ],
            [
                "@@type" => "Question",
                "name" => "Are Spokane towing services available 24/7?",
                "acceptedAnswer" => [
                    "@@type" => "Answer",
                    "text" => "Yes. Spokane towing services are available 24 hours a day, 7 days a week, including holidays."
                ]
            ],
            [
                "@@type" => "Question",
                "name" => "What areas do Spokane towing services cover?",
                "acceptedAnswer" => [
                    "@@type" => "Answer",
                    "text" => "All of Spokane County — including Spokane Valley, Liberty Lake, Cheney, Deer Park and Airway Heights — plus Coeur d'Alene, Post Falls and Hayden in North Idaho."
                ]
            ],
            [
                "@@type" => "Question",
                "name" => "Can you tow my vehicle to any location?",
                "acceptedAnswer" => [
                    "@@type" => "Answer",
                    "text" => "Yes — to any repair shop, dealership or location you choose within the service area. Long-distance towing is also available for interstate trips."
                ]
            ],
            [
                "@@type" => "Question",
                "name" => "Who will show up when I call?",
                "acceptedAnswer" => [
                    "@@type" => "Answer",
                    "text" => "We arrange your tow through local, licensed and insured tow operators who serve the Spokane area. You get the price and estimated arrival time on the phone before anyone is sent."
                ]
            ],
            [
                "@@type" => "Question",
                "name" => "Can you tow an AWD, lowered or damaged car?",
                "acceptedAnswer" => [
                    "@@type" => "Answer",
                    "text" => "Yes. Tell us when you call and a flatbed can be sent, which keeps all four wheels off the road. That is the safe choice for AWD, lowered, classic and accident-damaged vehicles."
                ]
            ],
            [
                "@@type" => "Question",
                "name" => "Can my car be towed from a parking lot or garage in downtown Spokane?",
                "acceptedAnswer" => [
                    "@@type" => "Answer",
                    "text" => "Usually, yes. Mention low clearance in parking garages so the right truck is sent. A standard flatbed may not fit in some low garages."
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    @include('partials.website-chat')
    @include('partials.analytics')
    @include('partials.clarity')
</head>
<body class="antialiased bg-black text-white">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50">
        <div class="absolute inset-0 bg-slate-900/90 backdrop-blur-md border-b border-white/10"></div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex justify-between items-center h-20">
                <a href="/">
                    <img src="/images/header-logo-384.webp" srcset="/images/header-logo-384.webp 384w, /images/header-logo-640.webp 640w" sizes="(min-width: 1024px) 288px, (min-width: 640px) 256px, 192px" alt="Spokane Towing" width="640" height="130" class="h-auto w-48 sm:w-64 lg:w-72 max-w-full">
                </a>
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="/spokane-towing-services" class="text-red-500 font-medium">Services</a>
                    <a href="/quote" class="text-gray-300 hover:text-white transition font-medium">Get Quote</a>
                    <a href="/faq" class="text-gray-300 hover:text-white transition font-medium">FAQ</a>
                    <a href="tel:+15097977999" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-3 rounded-xl hover:from-red-700 hover:to-red-800 transition font-semibold shadow-lg shadow-red-600/25 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span>(509) 797-7999</span>
                    </a>
                </nav>
                <div class="md:hidden">
                    <a href="tel:+15097977999" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-4 py-2 rounded-lg font-semibold text-sm flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span>Call Now</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="pt-32 md:pt-56 pb-20 bg-slate-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-red-600/5 to-transparent"></div>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="max-w-4xl mx-auto">
                <nav class="mb-6 flex items-center text-sm">
                    <a href="/" class="text-gray-400 hover:text-red-500 transition">Spokane Towing</a>
                    <svg class="w-4 h-4 mx-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-white">Spokane Towing Services</span>
                </nav>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                    Spokane Towing Services: <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-red-500">24/7 Local Help</span>
                </h1>
                <p class="text-xl text-gray-300 mb-8">
                    Spokane towing services across downtown, the South Hill, Spokane Valley and the West Plains — plus I-90, US-395, US-2 and US-195. One call to (509) 797-7999 gets a price and an arrival estimate.
                </p>

                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-slate-800/50 backdrop-blur-sm p-6 rounded-2xl border border-slate-700/50">
                        <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-red-500">24/7</div>
                        <div class="text-gray-400">Emergency Service</div>
                    </div>
                    <div class="bg-slate-800/50 backdrop-blur-sm p-6 rounded-2xl border border-slate-700/50">
                        <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-red-500">20-30</div>
                        <div class="text-gray-400">Min Typical Arrival</div>
                    </div>
                    <div class="bg-slate-800/50 backdrop-blur-sm p-6 rounded-2xl border border-slate-700/50">
                        <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-red-500">50+</div>
                        <div class="text-gray-400">Mile Service Area</div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="tel:+15097977999" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-8 py-4 rounded-xl hover:from-red-700 hover:to-red-800 transition font-semibold text-lg text-center shadow-lg shadow-red-600/25 flex items-center justify-center space-x-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span>Call (509) 797-7999</span>
                    </a>
                    <a href="/quote" class="bg-white/10 backdrop-blur-sm text-white px-8 py-4 rounded-xl hover:bg-white/20 transition font-semibold text-lg text-center border border-white/20">
                        Get Instant Quote
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="py-20 bg-black">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-5">Spokane towing services, around the clock</h2>
                <p class="text-lg md:text-xl text-gray-300 leading-relaxed mb-4">When you need <strong class="text-white">Spokane towing services</strong>, call (509) 797-7999 anytime. Spokane Towing is a dispatch line: we connect you with licensed and insured local tow operators for light-duty tows, flatbeds, roadside help and heavy vehicles.</p>
                <p class="text-gray-300 leading-relaxed mb-6">Stranded on I-90 through Sunset Hill, on US-395 / the North Spokane Corridor, on US-2 toward Airway Heights, or on US-195 south toward Cheney — or stuck downtown, on the South Hill, in Hillyard or out in Spokane Valley — tell the dispatcher where you are and they will arrange the right truck.</p>

                <div class="bg-slate-900/70 border border-slate-800 border-l-4 border-l-red-500/60 rounded-lg p-5 my-6 text-gray-300 leading-relaxed">Online estimates use a <strong class="text-white">$140 hook fee plus $6 per mile, with a $200 minimum</strong>. Most short tows inside Spokane land at $200. You always hear the exact price before a truck is sent. Full breakdown on the <a href="/towing-cost-spokane" class="text-red-500 font-semibold hover:underline">Spokane towing cost</a> page.</div>

                <!-- What happens when you call -->
                <div class="mb-12 mt-14 pt-10 border-t border-slate-800">
                    <h2 class="text-2xl md:text-3xl font-bold mb-6 text-white">What happens when you call for a tow</h2>
                    <ol class="space-y-4 my-6">
                        <li class="flex gap-4"><span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-full border border-red-500/50 text-red-400 text-sm font-bold">1</span><div class="pt-1"><p class="font-semibold text-white">Tell us where you are.</p><p class="text-gray-300 leading-relaxed mt-1">A cross street, highway exit or mile marker works — for example “I-90 westbound near Division” or “US-195 south of Hatch Road.”</p></div></li>
                        <li class="flex gap-4"><span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-full border border-red-500/50 text-red-400 text-sm font-bold">2</span><div class="pt-1"><p class="font-semibold text-white">Describe the vehicle and the problem.</p><p class="text-gray-300 leading-relaxed mt-1">Make, model, whether it rolls and steers, and if it is AWD, lowered or damaged. That decides whether a flatbed is needed.</p></div></li>
                        <li class="flex gap-4"><span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-full border border-red-500/50 text-red-400 text-sm font-bold">3</span><div class="pt-1"><p class="font-semibold text-white">Tell us where it is going.</p><p class="text-gray-300 leading-relaxed mt-1">Your mechanic, a dealership, your home or a body shop. Distance sets the mileage part of the price.</p></div></li>
                        <li class="flex gap-4"><span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-full border border-red-500/50 text-red-400 text-sm font-bold">4</span><div class="pt-1"><p class="font-semibold text-white">Get a price and an arrival estimate.</p><p class="text-gray-300 leading-relaxed mt-1">You hear both before a truck is sent, and you can say no. Typical arrival is about 20–30 minutes in most of the Spokane area; outlying spots and bad-weather nights can take longer.</p></div></li>
                        <li class="flex gap-4"><span class="shrink-0 flex items-center justify-center w-8 h-8 rounded-full border border-red-500/50 text-red-400 text-sm font-bold">5</span><div class="pt-1"><p class="font-semibold text-white">Stay safe while you wait.</p><p class="text-gray-300 leading-relaxed mt-1">On I-90, US-2, US-195 or US-395, stay buckled with hazards on, or wait well off the road behind a barrier. Do not stand between your car and traffic.</p></div></li>
                    </ol>
                </div>

                <!-- Pricing -->
                <div class="mb-12 bg-slate-800/50 backdrop-blur-sm p-8 rounded-2xl border border-slate-700/50">
                    <h2 class="text-2xl md:text-3xl font-bold mb-6 text-white">How much does Spokane towing cost?</h2>
                    <p class="text-gray-300 mb-4">Online estimates use a <strong class="text-white">$140 hook fee plus $6 per mile, with a $200 minimum</strong>. Most short tows inside the city land at the $200 minimum. Some worked examples at those rates:</p>
                    <ul class="space-y-2 text-gray-300 mb-4">
                        <li>• 5 miles (say, South Hill to a downtown shop): $140 + $30 = $170, so the $200 minimum applies</li>
                        <li>• 15 miles (say, North Spokane to Spokane Valley): $140 + $90 = <strong class="text-white">$230</strong></li>
                        <li>• 30 miles (say, Spokane to Coeur d'Alene): $140 + $180 = <strong class="text-white">$320</strong></li>
                    </ul>
                    <p class="text-gray-400 text-sm">These are estimates. Heavy-duty vehicles, winch-outs and difficult recoveries are priced separately, and your exact price is confirmed on the phone before dispatch. Use the <a href="/quote" class="text-red-500 hover:text-red-400 transition">instant towing quote calculator</a> for your route, or see the full <a href="/towing-cost-spokane" class="text-red-500 hover:text-red-400 transition">Spokane towing cost breakdown</a>.</p>
                </div>

                <div class="grid md:grid-cols-2 gap-8 mb-12">
                    <div class="bg-slate-800/50 backdrop-blur-sm p-8 rounded-2xl border border-slate-700/50">
                        <h3 class="text-2xl font-semibold mb-6 text-white">Emergency Towing Services</h3>
                        <ul class="space-y-4 text-gray-300">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <a href="/24-hour-towing" class="hover:text-red-500 transition">24/7 emergency response throughout Spokane</a>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <a href="/24-hour-towing" class="hover:text-red-500 transition">Accident recovery and wrecker service</a>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <a href="/24-hour-towing" class="hover:text-red-500 transition">Vehicle breakdown towing</a>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <a href="/winch-out-recovery" class="hover:text-red-500 transition">Off-road and winch-out recovery</a>
                            </li>
                        </ul>
                        <a href="/24-hour-towing" class="inline-flex items-center mt-6 text-red-500 hover:text-red-400 font-semibold transition">
                            24 Hour Towing details
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>

                    <div class="bg-slate-800/50 backdrop-blur-sm p-8 rounded-2xl border border-slate-700/50">
                        <h3 class="text-2xl font-semibold mb-6 text-white">Roadside Assistance</h3>
                        <ul class="space-y-4 text-gray-300">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <a href="/battery-jump-start" class="hover:text-red-500 transition">Battery jump start services</a>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <a href="/lockout-flat-tire" class="hover:text-red-500 transition">Flat tire changes</a>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <a href="/lockout-flat-tire" class="hover:text-red-500 transition">Lockout assistance</a>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-1 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <a href="/roadside-assistance" class="hover:text-red-500 transition">Emergency fuel delivery</a>
                            </li>
                        </ul>
                        <a href="/roadside-assistance" class="inline-flex items-center mt-6 text-red-500 hover:text-red-400 font-semibold transition">
                            Roadside Assistance details
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- All Services -->
                <div class="mb-12">
                    <h3 class="text-2xl font-semibold mb-6 text-white">Explore Spokane towing &amp; roadside services</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <a href="/24-hour-towing" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">24 Hour Emergency Towing</a>
                        <a href="/roadside-assistance" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Roadside Assistance</a>
                        <a href="/battery-jump-start" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Battery Jump Start</a>
                        <a href="/lockout-flat-tire" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Lockout & Flat Tire</a>
                        <a href="/flatbed-towing" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Flatbed Towing</a>
                        <a href="/heavy-duty-towing" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Heavy Duty Towing</a>
                        <a href="/commercial-towing" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Commercial Towing</a>
                        <a href="/motorcycle-towing" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Motorcycle Towing</a>
                        <a href="/winch-out-recovery" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Winch Out & Recovery</a>
                        <a href="/long-distance-towing" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Long Distance Towing</a>
                        <a href="/accident-towing-spokane" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Accident Towing</a>
                        <a href="/towed-car-spokane" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Car Towed? How to Find It</a>
                        <a href="/abandoned-vehicle-spokane" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Abandoned Vehicle? Who to Call</a>
                        <a href="/snow-emergency-towing-spokane" class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-5 py-4 text-gray-300 hover:text-white hover:border-red-500/50 transition">Snow Parking Rules & Stuck in Snow</a>
                        <a href="/quote" class="bg-red-600/20 border border-red-600/30 rounded-xl px-5 py-4 text-red-400 hover:text-red-300 hover:border-red-500/50 transition font-semibold">Get an Instant Quote →</a>
                    </div>
                </div>

                <!-- Types of Vehicles -->
                <div class="bg-red-600/10 border border-red-600/30 p-8 rounded-2xl mb-12">
                    <h3 class="text-2xl font-semibold mb-6 text-white">Vehicles Spokane towing services cover</h3>
                    <div class="grid md:grid-cols-3 gap-8">
                        <div>
                            <h4 class="font-semibold text-red-500 mb-3">Light-Duty Towing</h4>
                            <ul class="space-y-2 text-gray-300">
                                <li>• Cars and sedans</li>
                                <li>• SUVs and crossovers</li>
                                <li>• Pickup trucks</li>
                                <li>• <a href="/motorcycle-towing" class="hover:text-red-500 transition underline decoration-slate-600 hover:decoration-red-500">Motorcycles</a></li>
                                <li>• AWD and low cars on a <a href="/flatbed-towing" class="hover:text-red-500 transition underline decoration-slate-600 hover:decoration-red-500">flatbed tow truck</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-red-500 mb-3"><a href="/commercial-towing" class="hover:underline">Medium-Duty Towing</a></h4>
                            <ul class="space-y-2 text-gray-300">
                                <li>• Box trucks</li>
                                <li>• RVs and motorhomes</li>
                                <li>• Delivery vehicles</li>
                                <li>• Small buses</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-red-500 mb-3"><a href="/heavy-duty-towing" class="hover:underline">Heavy-Duty Towing</a></h4>
                            <ul class="space-y-2 text-gray-300">
                                <li>• Semi-trucks</li>
                                <li>• Commercial vehicles</li>
                                <li>• Construction equipment</li>
                                <li>• Large buses</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Service Areas -->
                <div class="mb-12">
                    <h3 class="text-2xl font-semibold mb-6 text-white">Spokane towing services coverage area</h3>
                    <p class="text-gray-300 mb-6 leading-relaxed">
                        Spokane towing services cover Spokane County and nearby cities. Local operators respond on the major highways, in neighborhoods from Browne&apos;s Addition to Moran Prairie, and in business districts across the Valley and West Plains.
                    </p>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="bg-slate-800/50 backdrop-blur-sm p-6 rounded-2xl border border-slate-700/50">
                            <h4 class="font-semibold text-white mb-3">Major Highways</h4>
                            <ul class="text-gray-400 space-y-2">
                                <li>• I-90 through downtown, Sunset Hill &amp; the Valley</li>
                                <li>• US-2 (Division St &amp; out to Airway Heights)</li>
                                <li>• US-195 (Latah Valley to Cheney)</li>
                                <li>• US-395 &amp; the North Spokane Corridor</li>
                                <li>• SR-290 (Trent Ave) &amp; SR-291 (Nine Mile)</li>
                            </ul>
                        </div>
                        <div class="bg-slate-800/50 backdrop-blur-sm p-6 rounded-2xl border border-slate-700/50">
                            <h4 class="font-semibold text-white mb-3">Spokane Neighborhoods</h4>
                            <ul class="text-gray-400 space-y-2">
                                <li>• Downtown &amp; Browne's Addition</li>
                                <li>• South Hill &amp; Moran Prairie</li>
                                <li>• Northwest Spokane, Five Mile &amp; Indian Trail</li>
                                <li>• Hillyard &amp; North Spokane</li>
                                <li>• <a href="/towing-spokane-valley" class="hover:text-red-500 transition">Spokane Valley</a></li>
                                <li>• West Plains</li>
                            </ul>
                        </div>
                        <div class="bg-slate-800/50 backdrop-blur-sm p-6 rounded-2xl border border-slate-700/50">
                            <h4 class="font-semibold text-white mb-3">Nearby Cities</h4>
                            <ul class="text-gray-400 space-y-2">
                                <li>• <a href="/towing-cheney" class="hover:text-red-500 transition">Cheney</a></li>
                                <li>• <a href="/towing-liberty-lake" class="hover:text-red-500 transition">Liberty Lake</a></li>
                                <li>• <a href="/towing-airway-heights" class="hover:text-red-500 transition">Airway Heights</a></li>
                                <li>• <a href="/towing-medical-lake" class="hover:text-red-500 transition">Medical Lake</a></li>
                                <li>• <a href="/towing-deer-park" class="hover:text-red-500 transition">Deer Park</a></li>
                                <li>• <a href="/towing-greenacres" class="hover:text-red-500 transition">Greenacres</a></li>
                            </ul>
                        </div>
                    </div>
                    <p class="mt-6">
                        <a href="/service-areas" class="text-red-500 hover:text-red-400 font-semibold transition">View all service areas →</a>
                        <span class="text-gray-400"> North Idaho: <a href="/towing-coeur-d-alene" class="hover:text-red-500">Coeur d'Alene</a>, <a href="/towing-post-falls" class="hover:text-red-500">Post Falls</a>, <a href="/towing-athol" class="hover:text-red-500">Athol</a> &amp; <a href="/towing-sandpoint" class="hover:text-red-500">Sandpoint</a>.</span>
                    </p>
                </div>

                <!-- Why Choose Us -->
                <div class="bg-gradient-to-r from-red-600 to-red-700 p-8 rounded-2xl mb-12 relative overflow-hidden">
                    <div class="absolute inset-0 bg-black/10"></div>
                    <div class="relative">
                        <h3 class="text-2xl font-semibold mb-6 text-white">Why call for Spokane towing services?</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="font-semibold text-white mb-2">One call, local help</h4>
                                <p class="text-white/80">Call one number and we connect you with a local Spokane tow company for cars, trucks, motorcycles and heavy vehicles.</p>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white mb-2">Typical 20–30 min arrival</h4>
                                <p class="text-white/80">Local operators covering Spokane typically arrive in about 20–30 minutes; you get an estimate when you call.</p>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white mb-2">Transparent pricing</h4>
                                <p class="text-white/80">No hidden fees. You hear the price for Spokane towing services before a truck is sent.</p>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white mb-2">Receipts for insurance</h4>
                                <p class="text-white/80">Ask for an itemized receipt so you can submit it to your insurer when towing is covered.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Section -->
                <div class="mt-14 pt-10 border-t border-slate-800">
                    <h3 class="text-2xl md:text-3xl font-bold mb-6 text-white">Frequently asked questions about Spokane towing services</h3>
                    <div class="divide-y divide-slate-800 border-y border-slate-800">
                        <div class="py-5">
                            <h4 class="text-lg font-semibold text-white mb-2">How much do Spokane towing services cost?</h4>
                            <p class="text-gray-300 leading-relaxed">Rates are a $140 hook fee plus $6 per mile, with a $200 minimum. Transparent pricing, no hidden fees. Call for a quote or use the <a href="/quote" class="text-red-500 font-semibold hover:underline">online calculator</a>. See the full <a href="/towing-cost-spokane" class="text-red-500 font-semibold hover:underline">Spokane towing cost breakdown</a>.</p>
                        </div>
                        <div class="py-5">
                            <h4 class="text-lg font-semibold text-white mb-2">Are Spokane towing services available 24/7?</h4>
                            <p class="text-gray-300 leading-relaxed">Yes. Spokane towing services are available 24 hours a day, 7 days a week, including holidays.</p>
                        </div>
                        <div class="py-5">
                            <h4 class="text-lg font-semibold text-white mb-2">What areas do Spokane towing services cover?</h4>
                            <p class="text-gray-300 leading-relaxed">All of Spokane County — including Spokane Valley, Liberty Lake, Cheney, Deer Park and Airway Heights — plus Coeur d&apos;Alene, Post Falls and Hayden in North Idaho.</p>
                        </div>
                        <div class="py-5">
                            <h4 class="text-lg font-semibold text-white mb-2">Can you tow my vehicle to any location?</h4>
                            <p class="text-gray-300 leading-relaxed">Yes — to any repair shop, dealership or location you choose within the service area. <a href="/long-distance-towing" class="text-red-500 font-semibold hover:underline">Long-distance towing</a> is also available for interstate trips.</p>
                        </div>
                        <div class="py-5">
                            <h4 class="text-lg font-semibold text-white mb-2">Who will show up when I call?</h4>
                            <p class="text-gray-300 leading-relaxed">We arrange your tow through local, licensed and insured tow operators who serve the Spokane area. You get the price and estimated arrival time on the phone before anyone is sent.</p>
                        </div>
                        <div class="py-5">
                            <h4 class="text-lg font-semibold text-white mb-2">Can you tow an AWD, lowered or damaged car?</h4>
                            <p class="text-gray-300 leading-relaxed">Yes. Tell us when you call and a <a href="/flatbed-towing" class="text-red-500 font-semibold hover:underline">flatbed</a> can be sent, which keeps all four wheels off the road. That is the safe choice for AWD, lowered, classic and accident-damaged vehicles.</p>
                        </div>
                        <div class="py-5">
                            <h4 class="text-lg font-semibold text-white mb-2">Can my car be towed from a parking lot or garage in downtown Spokane?</h4>
                            <p class="text-gray-300 leading-relaxed">Usually, yes. Mention low clearance in parking garages so the right truck is sent. A standard flatbed may not fit in some low garages.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-slate-900">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-white">Need Spokane Towing Services Now?</h2>
                <p class="text-xl mb-8 text-gray-300">Don't wait by the roadside. Call (509) 797-7999 any time, day or night, and we'll get a local tow truck headed your way.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="tel:+15097977999" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-8 py-4 rounded-xl hover:from-red-700 hover:to-red-800 transition font-semibold text-lg shadow-lg shadow-red-600/25 flex items-center justify-center space-x-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span>Call (509) 797-7999</span>
                    </a>
                    <a href="/quote" class="bg-white/10 backdrop-blur-sm text-white px-8 py-4 rounded-xl hover:bg-white/20 transition font-semibold text-lg border border-white/20">
                        Get Online Quote
                    </a>
                </div>
                <p class="mt-6 text-gray-500">Typical arrival: about 20–30 minutes • Available 24/7</p>
            </div>
        </div>
    </section>

    @include('partials.site-footer')
</body>
</html>
