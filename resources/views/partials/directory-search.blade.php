<div class="directory-search" hidden>
    <label class="sr-only" for="directory-filter">{{ $placeholder }}</label>
    <x-icon name="search"/>
    <input id="directory-filter" type="search" autocomplete="off" placeholder="{{ $placeholder }}" aria-controls="directory-items">
    <button type="button" aria-label="Clear search" data-clear hidden><x-icon name="close"/></button>
    <div role="status" class="sr-only"></div>
</div>
