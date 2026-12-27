@php
    $current = $errors->any() ? 'truck' : ($defaultIssue ?? 'truck');
    $rates = config('towing.pricing');
    $minimum = '$'.number_format($rates['minimum_charge']);
    $miles = floor(($rates['minimum_charge'] - $rates['hook_fee']) / $rates['per_mile']);
    $options = [
        'truck' => ['Tow my car', 'Need a', 'tow?', "About $minimum for up to $miles miles"],
        'battery' => ['Jump start', 'Dead', 'battery?', 'Get a jump where you’re parked.'],
        'tire' => ['Flat tire', 'Flat', 'tire?', 'A driver can put on your spare.'],
        'key' => ['Locked out', 'Locked', 'out?', 'We can help you get back in.'],
        'gas' => ['Out of gas', 'Out of', 'gas?', 'Get fuel delivered to your car.'],
        'stuck' => ['I’m stuck', 'Car', 'stuck?', 'Get pulled out of snow or mud.'],
    ];
@endphp
<section class="masthead" aria-labelledby="home-heading" data-assistance>
    <div class="rescue">
        <div class="rescue-media" aria-hidden="true">
            @foreach ($options as $symbol => $option)
                @include('partials.road-scene', ['initial' => $symbol === $current])
            @endforeach
        </div>
        <div class="wrap rescue-inner">
            <div class="rescue-copy">
                <p class="availability"><span aria-hidden="true"></span>24/7 {{ isset($city) ? 'towing in '.$city : ($kicker ?? 'Towing & roadside help') }}</p>
                <div aria-live="polite" aria-atomic="true">
                    <h1 id="home-heading">
                        <span class="sr-only">{{ $headline ?? 'Spokane towing and roadside help' }}. </span>
                        @foreach ($options as $symbol => [, $first, $last])
                            <span class="for-{{ $symbol }}">{{ $first }} <em>{{ $last }}</em></span>
                        @endforeach
                    </h1>
                    <div class="issue-answer">
                        @foreach ($options as $symbol => [, , , $answer])
                            <div class="for-{{ $symbol }} answer-{{ $symbol }}">
                                @if ($symbol === 'truck')
                                    <span class="sr-only">Standard tow. </span>{{ $answer }} <small>before tax</small>
                                @else
                                    {{ $answer }}
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @include('partials.rescue-actions', ['estimate' => true])
        </div>
    </div>
    @include('partials.help-options')
    <div class="service-help">
        <div class="wrap journey-inner">
            <div class="journey-map">
                @include('partials.spokane-map', ['home' => true])
            </div>
            @include('partials.quote-section')
            @include('partials.roadside-details')
        </div>
    </div>
</section>
