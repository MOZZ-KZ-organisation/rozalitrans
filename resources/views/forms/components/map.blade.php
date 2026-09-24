@use(Filament\Support\Facades\FilamentAsset)

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="{ state: $wire.$entangle('{{ $getStatePath() }}') }"
        x-init="$dispatch('init')"
        wire:ignore
    >
        <div id="map" style="height: 50dvh"></div>
        <p class="text-xs text-gray-400 mt-1">Кликните по карте, чтобы добавить остановку. Последняя добавленная точка
            становится конечной.</p>
    </div>
</x-dynamic-component>

@assets
<script src="https://mapgl.2gis.com/api/js/v1"></script>
<script src="https://unpkg.com/@2gis/mapgl-directions@^2/dist/directions.js"></script>
@endassets

@script
<script>
    let mapInitialized = false;

    $wire.on('init', () => {
        const map = new mapgl.Map(`map`, {
            key: '{{ config('services.2gis.key') }}',
            center: [76.947458, 43.230958], // Алматы
            zoom: 13,
        });
        const directions = new mapgl.Directions(map, {
            directionsApiKey: '{{ config('services.2gis.key') }}',
        });

        // Single marker shown when there is only one point (no route yet)
        let singleMarker = null;

        $wire.watch(`data.map`, () => updateRoute());
        $wire.watch(`data.end_stop`, () => updateRoute());

        function updateRoute() {
            directions.clear();

            // Remove single marker if it exists
            if (singleMarker) {
                singleMarker.destroy();
                singleMarker = null;
            }

            const points = [];
            const mapState = $wire.get('data.map');

            if (mapState) {
                for (const point of $wire.get('data.map')) {
                    points.push(Object.values(point));
                }
            } else {
                for (const key in $wire.get('data.stops')) {
                    const stop = $wire.get(`data.stops.${key}`);

                    if (stop.longitude && stop.latitude) {
                        points.push([
                            parseFloat(stop.longitude),
                            parseFloat(stop.latitude),
                        ]);
                    }
                }
            }

            for (const key in $wire.get('data.end_stop')) {
                const stop = $wire.get(`data.end_stop.${key}`);
                if (stop.longitude && stop.latitude) {
                    points.push([
                        parseFloat(stop.longitude),
                        parseFloat(stop.latitude),
                    ]);
                }
            }

            if (points.length === 1) {
                // Only one point — show a marker and center on it
                singleMarker = new mapgl.Marker(map, {
                    coordinates: points[0],
                });
                map.setCenter(points[0]);
            } else if (points.length >= 2) {
                directions.carRoute({points});
            }

            if (!mapInitialized && points.length >= 2) {
                // Центрирование карты
                const lngs = points.map(coord => coord[0]);
                const lats = points.map(coord => coord[1]);
                const bounds = {
                    northEast: [Math.max(...lngs), Math.max(...lats)],
                    southWest: [Math.min(...lngs), Math.min(...lats)],
                };

                map.fitBounds(bounds, {
                    padding: {top: 20, left: 60, bottom: 20, right: 60},
                });
            }
        }

        /**
         * Generates a simple unique key for new Repeater items,
         * similar to how Filament generates them internally.
         */
        function generateKey() {
            return Math.random().toString(36).substring(2, 10);
        }

        /**
         * Handles a map click:
         * 1. If there is already an end stop, moves it to regular stops.
         * 2. Creates a new end stop at the clicked coordinates.
         * 3. Updates the map state so the route re-renders.
         */
        map.on('click', (event) => {
            const [longitude, latitude] = event.lngLat;
            const lng = parseFloat(longitude.toFixed(6));
            const lat = parseFloat(latitude.toFixed(6));

            // --- 1. Check current end stop ---
            const currentEndStops = $wire.get('data.end_stop') ?? {};
            const endStopKeys = Object.keys(currentEndStops);

            // New regular stops state (copy of current)
            const currentStops = $wire.get('data.stops') ?? {};
            const newStops = {...currentStops};

            if (endStopKeys.length > 0) {
                // Move the existing end stop to regular stops
                const endKey = endStopKeys[0];
                const existingEnd = currentEndStops[endKey];

                const movedStop = {
                    ...existingEnd,
                    is_end: false,
                };

                const newKey = generateKey();
                newStops[newKey] = movedStop;
            }

            // --- 2. Build the new end stop ---
            const newEndKey = generateKey();
            const newEndStop = {
                is_end: true,
                name: `Остановка (${lat}, ${lng})`,
                latitude: String(lat),
                longitude: String(lng),
                search_address: null,
            };

            // --- 3. Commit to Livewire ---
            $wire.set('data.stops', newStops);
            $wire.set('data.end_stop', {[newEndKey]: newEndStop});

            // Update map points state so watchers re-render the route
            const allStopPoints = Object.values(newStops)
                .filter(s => s.longitude && s.latitude)
                .map(s => [parseFloat(s.longitude), parseFloat(s.latitude)]);

            allStopPoints.push([lng, lat]);

            $wire.set('data.map', allStopPoints.map(([lo, la]) => [lo, la]));
        });

        if (!mapInitialized) {
            updateRoute();
            mapInitialized = true;
        }
    });
</script>
@endscript
