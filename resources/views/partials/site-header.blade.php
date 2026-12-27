<header class="site-header {{ ($home ?? false) ? 'home-nav' : '' }}" id="main-header">
    <div class="wrap header-inner">
        <a class="brand" href="/" aria-label="Spokane Towing home">
            <img src="/images/spokane-towing.svg" alt="Spokane Towing" width="215" height="54">
        </a>
        <nav class="desktop-nav" aria-label="Main">
            <details class="service-menu" data-nav-menu>
                <summary>Services <x-icon name="chevron"/></summary>
                <div class="nav-box">
                    <a class="nav-all" href="/spokane-towing-services">All towing services <x-icon name="arrow"/></a>
                    <div class="nav-links">
                        @foreach (config('website.services') as $path => [$label])
                            <a href="/{{ $path }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
            </details>
            <a href="/service-areas">Service areas</a>
            <a href="/towing-cost-spokane">Pricing</a>
            <a href="/quote">Quick quote</a>
            <a href="/contact">Contact</a>
        </nav>
        <a class="button button-ink header-call" href="tel:+15097977999" aria-label="Call Spokane Towing at (509) 797-7999">
            <x-icon name="phone"/><span class="number">(509) 797-7999</span><span class="short">Call now</span>
        </a>
        <button class="locate-link" type="button" data-locate hidden><x-icon name="location"/> Locate me</button>
        <details class="mobile-nav" data-nav-menu>
            <summary aria-label="Main menu" data-menu-toggle><x-icon name="menu"/><x-icon name="close"/></summary>
            <nav class="nav-box" aria-label="Mobile">
                <a href="/quote">Get an instant quote <x-icon name="arrow"/></a>
                <a href="/spokane-towing-services">Towing services</a>
                <a href="/roadside-assistance">Roadside assistance</a>
                <a href="/service-areas">Service areas</a>
                <a href="/towing-cost-spokane">Pricing</a>
                <a href="/faq">FAQs</a>
                <a href="/contact">Contact</a>
                <button type="button" data-locate hidden><x-icon name="location"/> Find my location</button>
            </nav>
        </details>
    </div>
</header>
