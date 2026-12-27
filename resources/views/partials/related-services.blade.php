@php
    $options = $guide ?? false
        ? config('website.guides')
        : collect(config('website.services'))->map(fn ($service) => $service[0])->only([
            '24-hour-towing', 'roadside-assistance', 'battery-jump-start',
            'lockout-flat-tire', 'winch-out-recovery', 'heavy-duty-towing',
        ])->all();
@endphp
<aside class="related" aria-label="More help">
    <h2>{{ ($guide ?? false) ? 'More for drivers' : 'Need something else?' }}</h2>
    @foreach ($options as $path => $label)
        @unless (request()->is($path))
            <a href="/{{ $path }}">{{ $label }} <x-icon name="arrow"/></a>
        @endunless
    @endforeach
    <a href="/spokane-towing-services">All towing services <x-icon name="arrow"/></a>
    <a href="/service-areas">Service areas <x-icon name="arrow"/></a>
</aside>
