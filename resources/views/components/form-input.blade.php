@props(['field', 'label', 'type' => 'text'])
<div class="form-field">
    <label for="{{ $field }}">{{ $label }} @if (! $attributes->has('required'))<span>(optional)</span>@endif</label>
    <input id="{{ $field }}" type="{{ $type }}" wire:model.blur="{{ $field }}"
           @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
           {{ $attributes }}>
    @error($field)<p id="{{ $field }}-error" role="alert">{{ $message }}</p>@enderror
</div>
