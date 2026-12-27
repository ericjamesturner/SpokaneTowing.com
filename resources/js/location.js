// Only ask for position on a tap. Drivers can read their coordinates on a
// call without sending them to a map provider or sharing them with dispatch.
export function getLocation() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject(new Error('Location unavailable'));
            return;
        }
        navigator.geolocation.getCurrentPosition(({ coords }) => resolve(coords), reject, {
            maximumAge: 30000,
            timeout: 10000,
            enableHighAccuracy: true,
        });
    });
}

export function coordinates(coords) {
    return coords.latitude.toFixed(5) + ', ' + coords.longitude.toFixed(5);
}

export function locationError(error) {
    return error.code === 1
        ? 'Location access is off.'
        : 'We couldn’t find your location.';
}

// GPS works in more places than street addressing does. If Maps is slow or
// unavailable, keep the coordinates useful and let the driver carry on.
export async function nearbyAddress(coords) {
    if (!window.google?.maps?.importLibrary) return;
    const lookup = async () => {
        const { Geocoder } = await google.maps.importLibrary('geocoding');
        const response = await new Geocoder().geocode({
            location: { lat: coords.latitude, lng: coords.longitude },
        });
        return response.results?.[0]?.formatted_address;
    };
    let timeout;
    try {
        return await Promise.race([
            lookup(),
            new Promise(resolve => { timeout = setTimeout(resolve, 4000); }),
        ]);
    } catch {
        return undefined;
    } finally {
        clearTimeout(timeout);
    }
}

const dialog = document.querySelector('#find-location');
if (dialog?.showModal) {
    const message = dialog.querySelector('[data-location-message]');
    const position = dialog.querySelector('[data-coordinates]');
    const accuracy = dialog.querySelector('[data-accuracy]');
    const nearby = dialog.querySelector('[data-nearby]');
    const copy = dialog.querySelector('[data-copy]');
    const address = dialog.querySelector('[data-address]');
    const retry = dialog.querySelector('[data-retry]');
    let request = 0;
    let location;

    function reset() {
        request++;
        location = null;
        address.hidden = copy.hidden = nearby.hidden = retry.hidden = true;
        position.textContent = accuracy.textContent = nearby.textContent = '';
    }

    async function locate() {
        reset();
        const id = request;
        message.textContent = 'Finding your location…';
        try {
            const coords = await getLocation();
            if (request !== id) return;
            location = coords;
            position.textContent = coordinates(coords);
            message.textContent = 'Read these coordinates to us when you call.';
            accuracy.textContent = 'GPS accuracy is about ' + Math.ceil(coords.accuracy * 3.281).toLocaleString('en-US') + ' ft.';
            copy.hidden = !navigator.clipboard?.writeText;
            retry.hidden = coords.accuracy < 100;
            address.hidden = !window.google?.maps?.importLibrary;
        } catch (error) {
            if (request !== id) return;
            message.textContent = locationError(error) + ' You can still call with a cross street or nearby business.';
            retry.hidden = false;
        }
    }

    for (const button of document.querySelectorAll('[data-locate]')) {
        button.hidden = false;
        button.addEventListener('click', () => {
            const menu = button.closest('[data-nav-menu]');
            if (menu) {
                menu.open = false;
                menu.querySelector('summary').focus();
            }
            dialog.showModal();
            locate();
        });
    }

    dialog.addEventListener('close', reset);
    retry.addEventListener('click', locate);
    copy.addEventListener('click', async () => {
        const id = request;
        try {
            await navigator.clipboard.writeText(position.textContent);
            if (id === request) message.textContent = 'Coordinates copied.';
        } catch {
            if (id === request) message.textContent = 'Select the coordinates below to copy them.';
        }
    });
    address.addEventListener('click', async () => {
        const id = request;
        address.hidden = true;
        nearby.hidden = false;
        nearby.textContent = 'Checking with Google Maps…';
        const result = await nearbyAddress(location);
        if (id !== request) return;
        nearby.textContent = result
            ? 'Approximate address from Google Maps — ' + result
            : 'No street address found. Give us the coordinates above.';
    });
}
