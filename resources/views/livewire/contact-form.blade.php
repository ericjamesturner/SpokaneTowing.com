<section class="form-panel" data-clarity-mask="true">
    <h2>Send a message</h2>
    <p>For non-urgent questions, we’ll reply by email.</p>
    <noscript><p>Please call us or enable JavaScript to send a message.</p></noscript>
    <form wire:submit.prevent="submit" method="post">
        <div class="sr-only" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" name="website" id="website" wire:model="website" tabindex="-1" autocomplete="off">
        </div>
        <x-form-input field="name" label="Your name" required minlength="2" maxlength="100" autocomplete="name"/>
        <x-form-input field="email" type="email" label="Email" required maxlength="255" autocomplete="email"/>
        <x-form-input field="phone" type="tel" label="Phone" minlength="10" maxlength="20" autocomplete="tel"/>
        <x-form-input field="subject" label="Subject" required minlength="3" maxlength="200"/>
        <div class="form-field">
            <label for="message">Message</label>
            <textarea id="message" rows="5" wire:model.blur="message" required minlength="10" maxlength="5000"
                      @error('message') aria-invalid="true" aria-describedby="message-error" @enderror></textarea>
            @error('message')<p id="message-error" role="alert">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="button button-ink" wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove wire:target="submit">Send message</span>
            <span wire:loading wire:target="submit">Sending…</span>
            <x-icon name="arrow"/>
        </button>
    </form>
</section>
