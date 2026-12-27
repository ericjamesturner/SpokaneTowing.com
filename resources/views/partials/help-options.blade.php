<fieldset class="wrap help-options">
    <legend class="sr-only">Select the help you need</legend>
    <div class="option-list">
        @foreach ($options as $symbol => [$label])
            <label>
                <input type="radio" name="issue" value="{{ $symbol }}" class="sr-only" @checked($symbol === $current)>
                <x-service-icon :name="$symbol"/>
                <span class="service-label">{{ $label }}</span>
            </label>
        @endforeach
    </div>
</fieldset>
