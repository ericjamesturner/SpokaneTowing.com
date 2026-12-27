<div class="form-layout">
    <section class="form-intro">
        <p class="eyebrow">Quote {{ $quote->quote_number }}</p>
        <h1>Request your tow</h1>
        <p>Estimated at <strong>${{ number_format($quote->total, 2) }}</strong> before tax. Call to confirm the price and pickup time.</p>
        <a class="button button-call" href="tel:+15097977999"><x-icon name="phone"/> Call (509) 797-7999</a>
        @include('partials.trip')
        <a class="text-link" href="{{ route('quote.show', $quote) }}"><x-icon name="back"/> Back to quote</a>
    </section>

    <form class="form-panel" wire:submit.prevent="submit" method="post">
        <h2>Contact details</h2>
        <p>We save your changes to this quote as you go.</p>
        <noscript><p>Please call us or enable JavaScript to continue.</p></noscript>
        <x-form-input field="customer_name" label="Full name" autocomplete="name" required minlength="2" maxlength="255"/>
        <x-form-input field="customer_phone" label="Phone" type="tel" autocomplete="tel" required minlength="10" maxlength="20"/>
        <x-form-input field="customer_email" label="Email" type="email" autocomplete="email" required maxlength="255"/>
        <x-form-input field="home_address" label="Home address" autocomplete="street-address" required minlength="5" maxlength="255"/>
        <h2>Vehicle details</h2>
        <div class="form-row">
            <x-form-input field="vehicle_year" label="Year" type="number" inputmode="numeric" required min="1900" :max="now()->year + 1"/>
            <x-form-input field="vehicle_make" label="Make" required minlength="2" maxlength="255"/>
            <x-form-input field="vehicle_model" label="Model" required maxlength="255"/>
        </div>
        <div class="form-field">
            <label for="problem">What happened?</label>
            <select id="problem" wire:model.live="problem" required>
                <option value="">Choose a problem</option>
                <option value="accident">Accident</option>
                <option value="breakdown">Breakdown or won’t start</option>
                <option value="flat_tire">Flat tire</option>
                <option value="stuck">Stuck or off the road</option>
                <option value="other">Other</option>
            </select>
            @error('problem')<p role="alert">{{ $message }}</p>@enderror
        </div>
        @if ($problem === 'other')
            <div class="form-field">
                <label for="problem_other">Describe the problem</label>
                <textarea id="problem_other" wire:model.blur="problem_other" rows="3" required></textarea>
                @error('problem_other')<p role="alert">{{ $message }}</p>@enderror
            </div>
        @endif
        <button type="submit" class="button button-ink" wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove wire:target="submit">Send booking request</span>
            <span wire:loading wire:target="submit">Sending…</span>
            <x-icon name="arrow"/>
        </button>
    </form>
</div>
