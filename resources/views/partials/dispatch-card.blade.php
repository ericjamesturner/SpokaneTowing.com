<aside class="dispatch-card">
    @include('partials.availability')
    <h2>{{ $cardTitle ?? 'Need help now?' }}</h2>
    <p>{{ $cardText ?? 'Call for the price and estimated arrival time at your location.' }}</p>
    <a class="button button-call" href="tel:+15097977999"><x-icon name="phone"/> (509) 797-7999</a>
    <a class="button button-ghost" href="{{ $quoteLink ?? '/quote' }}"><x-icon name="bolt"/> Quick quote</a>
    <button type="button" class="text-link" data-locate hidden><x-icon name="location"/> Find my location</button>
</aside>
