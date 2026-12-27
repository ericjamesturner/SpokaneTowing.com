@if ($guide)
    <section class="guide-heading">
        <div class="wrap">
            @include('partials.breadcrumbs')
            <h1>{{ $headline }}</h1>
            <p>{{ $intro }}</p>
            @yield('guide-actions')
        </div>
    </section>
@else
    @php
        $scene = match ($slug) {
            'battery-jump-start' => 'battery',
            'lockout-flat-tire' => 'key',
            'winch-out-recovery' => 'stuck',
            'heavy-duty-towing', 'commercial-towing' => 'heavy',
            'motorcycle-towing' => 'motorcycle',
            default => 'truck',
        };
    @endphp
    <section class="rescue service-rescue">
        <div class="rescue-media" aria-hidden="true">
            @include('partials.road-scene', ['symbol' => $scene, 'initial' => true])
        </div>
        <div class="wrap rescue-inner">
            <div class="rescue-copy">
                <p class="availability"><span aria-hidden="true"></span>24/7 {{ $slug === '24-hour-towing' ? 'Emergency towing' : $label }}</p>
                <h1>{{ $headline }}</h1>
                <p class="service-summary">{{ $intro }}</p>
            </div>
            @include('partials.rescue-actions', ['estimate' => ! $byPhone])
        </div>
    </section>
    @unless ($byPhone)
        <div class="wrap service-quote">@include('partials.quote-section')</div>
    @endunless
    <div class="wrap local-crumb">@include('partials.breadcrumbs')</div>
@endif
