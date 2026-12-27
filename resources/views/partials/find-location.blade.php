<dialog class="location-dialog" id="find-location" data-clarity-mask="true" aria-labelledby="location-title">
    <form method="dialog"><button class="close" aria-label="Close"><x-icon name="close"/></button></form>
    <x-icon name="location" class="location-symbol"/>
    <h2 id="location-title">Your location</h2>
    <div role="status">
        <p data-location-message></p>
        <strong data-coordinates></strong>
        <p data-accuracy></p>
        <p data-nearby hidden></p>
    </div>
    <div class="dialog-actions">
        <button type="button" class="text-link" data-copy hidden><x-icon name="copy"/> Copy coordinates</button>
        <button type="button" class="text-link" data-retry hidden><x-icon name="location"/> Try again</button>
        <button type="button" class="text-link" data-address hidden><x-icon name="pin"/> Check address with Google Maps</button>
    </div>
    <p>On a highway, tell us your direction of travel and the nearest exit or mile marker you remember.</p>
    <a class="button button-call" href="tel:+15097977999"><x-icon name="phone"/>Call (509) 797-7999</a>
</dialog>
