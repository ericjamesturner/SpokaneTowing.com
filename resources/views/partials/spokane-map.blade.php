<div class="spokane-map">
    @isset($map)
        <img loading="lazy" fetchpriority="low" src="/images/areas/{{ $map }}.webp" width="1290" height="1170" alt="Street map of {{ $city }}">
    @else
        <picture>
            @if ($home ?? false)
                <source media="(max-width: 759px)" type="image/avif" srcset="/images/spokane-map-mobile.avif" width="856" height="428">
                <source media="(max-width: 759px)" srcset="/images/spokane-map-mobile.webp" width="856" height="428">
            @endif
            <img loading="lazy" fetchpriority="low" src="/images/spokane-map-small.webp"
                 srcset="/images/spokane-map-small.webp 860w, /images/spokane-map.webp 1420w"
                 sizes="{{ ($backdrop ?? false) ? '100vw' : '(min-width: 920px) 62vw, 100vw' }}"
                 width="860" height="780" alt="Street map of central Spokane along Interstate 90">
        </picture>
    @endisset
    @unless ($backdrop ?? false)
        <button type="button" data-locate hidden aria-label="Find my location"><x-icon name="location"/><span>Find my location</span></button>
    @endunless
    <small><a href="https://www.openmaptiles.org/">© OpenMapTiles</a> <a href="https://www.openstreetmap.org/copyright">© OpenStreetMap</a></small>
</div>
