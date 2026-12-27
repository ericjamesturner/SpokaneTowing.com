<section id="quote" class="quote-panel" aria-labelledby="quote-heading" tabindex="-1">
    <form action="{{ route('quote.store') }}" method="POST" data-quote-form data-clarity-mask="true">
        @csrf
        <div class="quote-header">
            <h2 id="quote-heading"><x-icon name="bolt"/> Quick quote</h2>
            <p class="quote-caption">Get an instant tow estimate</p>
            <button class="text-link route-edit" type="button" data-back hidden><x-icon name="back"/> Edit route</button>
        </div>
        @if ($errors->any())
            <div role="alert" class="alert" tabindex="-1" data-form-errors>
                <strong>Check your details</strong>
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        <div class="quote-step" data-route>
            <div class="quote-input">
                <x-icon name="pin"/>
                <label for="from-address" class="sr-only">Pickup location</label>
                <input type="text" id="from-address" name="from" value="{{ old('from') }}" placeholder="Pickup location"
                       minlength="5" maxlength="255" autocomplete="off" enterkeyhint="next" required>
                <button type="button" class="use-location" data-gps title="Use my location" aria-label="Use my location for pickup" hidden>
                    <x-icon name="location"/><span>Use my location</span>
                </button>
            </div>
            <div class="quote-input">
                <x-icon name="destination"/>
                <label for="to-address" class="sr-only">Drop-off location</label>
                <input type="text" id="to-address" name="to" value="{{ old('to') }}" placeholder="Drop-off location"
                       minlength="5" maxlength="255" autocomplete="off" enterkeyhint="next" required>
            </div>
            <button type="button" class="button button-ink" data-next hidden>Continue <x-icon name="arrow"/></button>
            <p class="quote-feedback" data-gps-message role="status"></p>
        </div>
        <div class="quote-step" data-contact>
            <div class="quote-input">
                <x-icon name="user"/>
                <label for="customer-name" class="sr-only">Your name</label>
                <input type="text" id="customer-name" name="name" value="{{ old('name') }}" placeholder="Your name"
                       maxlength="255" autocomplete="name" enterkeyhint="next" required>
            </div>
            <div class="quote-input">
                <x-icon name="phone"/>
                <label for="customer-phone" class="sr-only">Phone number</label>
                <input type="tel" id="customer-phone" name="phone" value="{{ old('phone') }}" placeholder="Phone number"
                       maxlength="20" autocomplete="tel" enterkeyhint="go" required>
            </div>
            <button type="submit" class="button button-ink" data-submit>
                <span>Get instant quote</span> <x-icon name="arrow"/>
            </button>
            <p class="quote-consent">By submitting, you agree to our <a href="/terms-of-service">Terms</a> and <a href="/privacy-policy">Privacy Policy</a> and consent to calls and texts about your quote. Call to confirm the price and book.</p>
        </div>
    </form>
</section>
