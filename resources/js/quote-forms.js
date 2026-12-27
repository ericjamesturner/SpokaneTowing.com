import { coordinates, getLocation, locationError, nearbyAddress } from './location';

// Keep Maps off the initial loading path. Both fields stay editable when the
// Places library is blocked, slow to load, or not configured.
const initialized = new WeakSet();
let placesPromise;
async function enablePlaces(scope) {
    if (!window.google?.maps?.importLibrary) return;
    try {
        placesPromise ??= google.maps.importLibrary('places');
        const { Autocomplete } = await placesPromise;
        for (const input of scope.querySelectorAll('input[name="from"], input[name="to"], #home_address')) {
            if (initialized.has(input)) continue;
            const autocomplete = new Autocomplete(input, {
                bounds: { south: 46.2088, west: -118.8760, north: 49.1088, east: -116.0760 },
                componentRestrictions: { country: 'us' },
                fields: ['formatted_address'],
            });
            autocomplete.addListener('place_changed', () => {
                const address = autocomplete.getPlace()?.formatted_address;
                if (address) {
                    input.value = address;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
            initialized.add(input);
        }
    } catch {
        placesPromise = undefined;
    }
}

function bindPickup(form) {
    const input = form.elements.from;
    const gps = form.querySelector('[data-gps]');
    const message = form.querySelector('[data-gps-message]');
    const next = form.querySelector('[data-next]');
    let request = 0;
    function reset() {
        request++;
        gps.disabled = next.disabled = false;
        message.textContent = '';
    }
    input.addEventListener('input', reset);
    gps.hidden = false;
    gps.addEventListener('click', async () => {
        const id = ++request;
        gps.disabled = next.disabled = true;
        message.textContent = 'Finding your pickup…';
        try {
            const coords = await getLocation();
            if (id !== request) return;
            const address = await nearbyAddress(coords);
            if (id !== request) return;
            input.value = address || coordinates(coords);
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
            message.textContent = address
                ? 'Approximate address from Google Maps. Check your pickup before continuing.'
                : 'Using GPS coordinates for pickup. Check your location before continuing.';
        } catch (error) {
            if (id !== request) return;
            reset();
            message.textContent = locationError(error) + ' Enter a nearby address or business.';
            input.focus();
        }
    });
}

function setupQuote(form) {
    const route = form.querySelector('[data-route]');
    const contact = form.querySelector('[data-contact]');
    const next = form.querySelector('[data-next]');
    const back = form.querySelector('[data-back]');
    const caption = form.querySelector('.quote-caption');
    const submit = form.querySelector('[data-submit]');
    const submitText = submit.querySelector('span');

    // Start with an ordinary four-input POST. Enhance it into two short steps
    // only after the module is available, keeping the same field names and URL.
    function showRoute(editing) {
        route.hidden = next.hidden = caption.hidden = !editing;
        contact.hidden = back.hidden = editing;
        for (const field of contact.querySelectorAll('input')) field.disabled = editing;
    }
    function advance() {
        if (next.disabled || !form.reportValidity()) return;
        showRoute(false);
        form.elements.name.focus();
    }
    next.addEventListener('click', advance);
    back.addEventListener('click', () => {
        showRoute(true);
        form.elements.from.focus();
    });
    form.addEventListener('submit', event => {
        if (!route.hidden || submit.disabled) {
            event.preventDefault();
            if (!route.hidden) advance();
            return;
        }
        submit.disabled = true;
        submitText.textContent = 'Calculating…';
    });
    window.addEventListener('pageshow', () => {
        showRoute(!route.hidden);
        submit.disabled = false;
        submitText.textContent = 'Get instant quote';
    });
    showRoute(true);
    bindPickup(form);
    route.addEventListener('focusin', event => {
        if (event.target.matches('input')) enablePlaces(form);
    });
    if (route.contains(document.activeElement)) enablePlaces(form);
    form.querySelector('[data-form-errors]')?.focus();
}

for (const form of document.querySelectorAll('[data-quote-form]')) setupQuote(form);

document.querySelector('#home_address')?.addEventListener('focus', event => enablePlaces(event.target.form));

const routeMap = document.querySelector('[data-directions]');
if (routeMap && window.google?.maps?.importLibrary) {
    import('./quote-map').then(({ drawRoute }) => drawRoute(routeMap));
}
