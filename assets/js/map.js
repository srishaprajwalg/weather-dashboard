/**
 * assets/js/map.js
 * ---------------------------------------------------------
 * Interactive Weather Map using Leaflet + OpenStreetMap
 * (No API key needed!). Falls back cleanly if offline.
 */

const WeatherMap = (() => {
    const mapContainer = document.getElementById('weather-map');
    let map = null;
    let activeMarker = null;
    let presetLayer = null;
    let cityMarkers = [];
    let currentUnit = 'C';
    let onSelectCityCallback = null;
    let onSelectCoordsCallback = null;

    function formatTemp(tempC) {
        return currentUnit === 'F' ? `${Math.round((tempC * 9) / 5 + 32)}°F` : `${tempC}°C`;
    }

    function init(mapCities, onCityClick, onCoordsClick) {
        onSelectCityCallback = onCityClick;
        onSelectCoordsCallback = onCoordsClick;

        if (typeof L === 'undefined') {
            mapContainer.innerHTML = '<div style="padding: 24px; text-align: center; opacity: 0.85;">Map tiles unavailable offline. Use the search bar or quick city buttons above!</div>';
            return;
        }

        map = L.map('weather-map', {
            zoomControl: true,
            attributionControl: true
        }).setView([12.9716, 77.5946], 4);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        presetLayer = L.layerGroup().addTo(map);
        renderPresetPins(mapCities || []);

        map.on('click', (e) => {
            if (onSelectCoordsCallback) {
                onSelectCoordsCallback(e.latlng.lat, e.latlng.lng);
            }
        });
    }

    function renderPresetPins(cities) {
        if (!map || !presetLayer) return;
        presetLayer.clearLayers();
        cityMarkers = cities;

        cities.forEach((c) => {
            const icon = L.divIcon({
                className: 'custom-map-pin-wrap',
                html: `<div class="map-temp-pin">${c.city} ${formatTemp(c.temp_c)}</div>`,
                iconSize: null
            });

            const marker = L.marker([c.lat, c.lon], { icon }).addTo(presetLayer);
            marker.on('click', (e) => {
                L.DomEvent.stopPropagation(e);
                if (onSelectCityCallback) {
                    onSelectCityCallback(c.city);
                }
            });
        });
    }

    function focusLocation(weather) {
        if (!map || !weather || typeof weather.lat !== 'number') return;

        map.flyTo([weather.lat, weather.lon], 7, { duration: 1.1 });

        if (activeMarker) {
            map.removeLayer(activeMarker);
        }

        const tempStr = formatTemp(weather.temp_c);
        activeMarker = L.circleMarker([weather.lat, weather.lon], {
            radius: 10,
            color: '#ffffff',
            weight: 3,
            fillColor: '#ffd166',
            fillOpacity: 0.95
        }).addTo(map);

        activeMarker.bindPopup(
            `<strong>${weather.city}</strong><br>${tempStr} • ${weather.description}`
        ).openPopup();
    }

    function setUnit(unit) {
        currentUnit = unit;
        if (cityMarkers.length) {
            renderPresetPins(cityMarkers);
        }
    }

    function updatePins(newCities) {
        if (Array.isArray(newCities)) {
            renderPresetPins(newCities);
        }
    }

    return { init, focusLocation, setUnit, updatePins };
})();
