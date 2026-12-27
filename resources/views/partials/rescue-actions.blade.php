<div class="dial">
    <div class="rescue-actions">
        <a href="tel:+15097977999" class="call-rescue"><x-icon name="phone"/> Call (509) 797-7999</a>
        @if ($estimate)
            <a href="#quote" class="estimate-rescue" aria-label="Quick quote for a tow"><x-icon name="bolt"/> Quick quote</a>
        @endif
    </div>
    @if ($estimate)
        <p>Call for your price and <span class="tow-time">pickup</span><span class="road-time">wait</span> time.</p>
    @else
        <button class="text-link" type="button" data-locate hidden><x-icon name="location"/> Find my location</button>
    @endif
</div>
