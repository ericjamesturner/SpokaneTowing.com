<footer class="site-footer">
    <div class="wrap">
        <div class="footer-top">
            <div class="footer-brand">
                <a class="brand" href="/"><img src="/images/spokane-towing.svg" alt="Spokane Towing" width="215" height="54" loading="lazy"></a>
                <p>We connect drivers with licensed and insured local towing operators across the Inland Northwest.</p>
                <a class="phone-link" href="tel:+15097977999"><x-icon name="phone"/> (509) 797-7999</a>
            </div>
            <div class="footer-links">
                <h2>Get help</h2>
                <a href="/quote">Get an instant quote</a>
                <a href="/spokane-towing-services">Towing services</a>
                <a href="/service-areas">Service areas</a>
                <a href="/faq">FAQs</a>
                <a href="/contact">Contact</a>
            </div>
            <div class="footer-links">
                <h2>Driver guides</h2>
                @foreach (config('website.guides') as $path => $label)
                    <a href="/{{ $path }}">{{ $label }}</a>
                @endforeach
            </div>
            <div class="footer-links">
                <h2>Roadside help</h2>
                <a href="/24-hour-towing">Emergency towing</a>
                <a href="/roadside-assistance">Roadside assistance</a>
                <a href="/battery-jump-start">Battery jump start</a>
                <a href="/lockout-flat-tire">Lockouts &amp; flat tires</a>
                <a href="/winch-out-recovery">Winch-out &amp; recovery</a>
            </div>
        </div>
        <div class="footer-index">
            <details>
                <summary>All services <x-icon name="chevron"/></summary>
                <div>
                    @foreach (config('website.services') as $path => [$label])
                        <a href="/{{ $path }}">{{ $label }}</a>
                    @endforeach
                </div>
            </details>
            @foreach (config('website.areas') as $region => $cities)
                <details>
                    <summary>{{ $region }} service areas <x-icon name="chevron"/></summary>
                    <div>
                        @foreach ($cities as $path => [$city])
                            <a href="/{{ $path }}">{{ $city }}</a>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Spokane Towing</span>
            <a href="/privacy-policy">Privacy Policy</a>
            <a href="/terms-of-service">Terms of Service</a>
        </div>
    </div>
</footer>
