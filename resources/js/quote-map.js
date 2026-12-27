// Estimates and booking by phone remain usable even if Maps is unavailable.
export async function drawRoute(element) {
    try {
        const [{ Map }, { DirectionsService, DirectionsRenderer }] = await Promise.all([
            google.maps.importLibrary('maps'),
            google.maps.importLibrary('routes'),
        ]);
        const directions = await new DirectionsService().route({
            origin: element.dataset.from,
            destination: element.dataset.to,
            travelMode: 'DRIVING',
        });
        element.hidden = false;
        const map = new Map(element, {
            center: { lat: 47.6588, lng: -117.426 },
            zoom: 10,
            mapTypeControl: false,
            streetViewControl: false,
            gestureHandling: 'cooperative',
        });
        new DirectionsRenderer({
            map,
            directions,
            polylineOptions: { strokeColor: '#d64107', strokeWeight: 5 },
        });
    } catch {
        element.hidden = true;
    }
}
