/**
 * assets/js/app.js
 * ---------------------------------------------------------
 * Main Dashboard Controller in JS:
 * Coordinates search, °C/°F unit switching, hourly timeline
 * & scrubber, 7-day prediction, sky animation preview, and map.
 */

(() => {
    const initialWeatherEl = document.getElementById('initial-weather-data');
    const mapCitiesEl = document.getElementById('map-cities-data');

    let currentWeather = JSON.parse(initialWeatherEl.textContent || '{}');
    const mapCities = JSON.parse(mapCitiesEl.textContent || '[]');

    let unit = currentWeather.default_unit || 'C';
    let selectedHourIndex = 0;
    let selectedDayIndex = 0;
    let skyOverride = 'auto';

    // DOM Elements
    const searchForm = document.getElementById('search-form');
    const cityInput = document.getElementById('city-input');
    const searchBtn = document.getElementById('search-btn');
    const errorBox = document.getElementById('error-box');
    const dashboardGrid = document.getElementById('dashboard-grid');

    const cityNameEl = document.getElementById('city-name');
    const cityMetaEl = document.getElementById('city-meta');
    const weatherEmojiEl = document.getElementById('weather-emoji');
    const temperatureEl = document.getElementById('temperature');
    const descriptionEl = document.getElementById('weather-description');
    const highLowEl = document.getElementById('high-low-today');
    const adviceListEl = document.getElementById('advice-list');

    const feelsLikeEl = document.getElementById('feels-like');
    const humidityEl = document.getElementById('humidity');
    const windSpeedEl = document.getElementById('wind-speed');
    const pressureEl = document.getElementById('pressure');
    const aqiValEl = document.getElementById('aqi-val');
    const uvValEl = document.getElementById('uv-val');
    const coordsBadgeEl = document.getElementById('coords-badge');

    const sunriseEl = document.getElementById('sunrise-time');
    const sunsetEl = document.getElementById('sunset-time');
    const sunDotEl = document.getElementById('sun-dot');

    const timelineSlider = document.getElementById('timeline-slider');
    const scrubberBadge = document.getElementById('scrubber-badge');
    const timelineInfoEl = document.getElementById('timeline-selected-info');
    const hourlyStripEl = document.getElementById('hourly-strip');

    const dailyListEl = document.getElementById('daily-list');
    const selectedDayPill = document.getElementById('selected-day-pill');

    function pickEmoji(condition) {
        const text = (condition || '').toLowerCase();
        if (text.includes('night')) return '🌙';
        if (text.includes('thunder') || text.includes('storm')) return '⛈️';
        if (text.includes('rain') || text.includes('drizzle')) return '🌧️';
        if (text.includes('snow')) return '❄️';
        if (text.includes('clear') || text.includes('sun')) return '☀️';
        return '⛅';
    }

    function formatTemp(tempC) {
        const val = unit === 'F' ? Math.round((tempC * 9) / 5 + 32) : tempC;
        return `${val}°${unit}`;
    }

    function formatTempShort(tempC) {
        const val = unit === 'F' ? Math.round((tempC * 9) / 5 + 32) : tempC;
        return `${val}°`;
    }

    function updateSunArc(sunriseStr, sunsetStr) {
        sunriseEl.textContent = sunriseStr;
        sunsetEl.textContent = sunsetStr;

        const now = new Date();
        const nowMins = now.getHours() * 60 + now.getMinutes();
        const [srH, srM] = sunriseStr.split(':').map(Number);
        const [ssH, ssM] = sunsetStr.split(':').map(Number);
        const startMins = srH * 60 + srM;
        const endMins = ssH * 60 + ssM;

        let t = (nowMins - startMins) / Math.max(1, endMins - startMins);
        t = Math.max(0, Math.min(1, t));

        // Quadratic Bezier point along M 20 75 Q 150 -10 280 75
        const x = (1 - t) * (1 - t) * 20 + 2 * (1 - t) * t * 150 + t * t * 280;
        const y = (1 - t) * (1 - t) * 75 + 2 * (1 - t) * t * -10 + t * t * 75;
        sunDotEl.setAttribute('cx', x.toFixed(1));
        sunDotEl.setAttribute('cy', y.toFixed(1));
    }

    function renderHero(w) {
        cityNameEl.textContent = w.country && w.country !== 'LOCAL' ? `${w.city}, ${w.country}` : w.city;
        const nowStr = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        cityMetaEl.textContent = `Updated ${nowStr} • Local PHP Weather Engine`;

        weatherEmojiEl.textContent = pickEmoji(w.condition);
        temperatureEl.textContent = formatTemp(w.temp_c);
        descriptionEl.textContent = w.description;

        const today = w.daily[0];
        highLowEl.textContent = `H: ${formatTempShort(today.high_c)}   L: ${formatTempShort(today.low_c)}`;

        adviceListEl.innerHTML = (w.advice || [])
            .map((tip) => `<span class="advice-pill">${tip}</span>`)
            .join('');

        feelsLikeEl.textContent = formatTemp(w.feels_like_c);
        humidityEl.textContent = `${w.humidity}%`;
        windSpeedEl.textContent = `${w.wind_kmh} km/h`;
        pressureEl.textContent = `${w.pressure} hPa`;
        aqiValEl.textContent = `${w.aqi} (${w.aqi_label})`;
        uvValEl.textContent = `${w.uv} (${w.uv_label})`;
        coordsBadgeEl.textContent = `${w.lat.toFixed(2)}°, ${w.lon.toFixed(2)}°`;

        updateSunArc(w.sunrise, w.sunset);

        if (skyOverride === 'auto') {
            WeatherBackground.setWeatherType(w.condition);
        }
    }

    function renderHourly(w) {
        const hours = w.hourly || [];
        hourlyStripEl.innerHTML = hours
            .map((h, idx) => `
                <div class="hour-item ${idx === selectedHourIndex ? 'active' : ''}" data-idx="${idx}">
                    <div class="hour-time">${h.label}</div>
                    <div class="hour-emoji">${pickEmoji(h.condition)}</div>
                    <div class="hour-temp">${formatTempShort(h.temp_c)}</div>
                    <div class="hour-rain">💧 ${h.rain_chance}%</div>
                </div>
            `)
            .join('');

        hourlyStripEl.querySelectorAll('.hour-item').forEach((el) => {
            el.addEventListener('click', () => {
                selectHour(Number(el.dataset.idx));
            });
        });

        selectHour(selectedHourIndex, false);
        WeatherChart.update(hours, unit, null, selectedHourIndex);
    }

    function selectHour(idx, redrawChart = true) {
        const hours = currentWeather.hourly || [];
        if (!hours[idx]) return;
        selectedHourIndex = idx;

        timelineSlider.value = idx;
        scrubberBadge.textContent = hours[idx].label;
        timelineInfoEl.textContent = `${hours[idx].label}: ${formatTemp(hours[idx].temp_c)} • ${hours[idx].condition} • Rain ${hours[idx].rain_chance}% • Wind ${hours[idx].wind_kmh} km/h`;

        hourlyStripEl.querySelectorAll('.hour-item').forEach((el, i) => {
            el.classList.toggle('active', i === idx);
        });

        const activeCard = hourlyStripEl.querySelector(`.hour-item[data-idx="${idx}"]`);
        if (activeCard) {
            activeCard.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }

        if (redrawChart) {
            WeatherChart.setSelectedHour(idx);
        }
    }

    function renderDaily(w) {
        const days = w.daily || [];
        const minAll = Math.min(...days.map((d) => d.low_c));
        const maxAll = Math.max(...days.map((d) => d.high_c));
        const span = Math.max(1, maxAll - minAll);

        dailyListEl.innerHTML = days
            .map((d, idx) => {
                const leftPct = ((d.low_c - minAll) / span) * 100;
                const widthPct = Math.max(10, ((d.high_c - d.low_c) / span) * 100);
                return `
                    <div class="day-row ${idx === selectedDayIndex ? 'active' : ''}" data-day="${idx}">
                        <div class="day-name">${d.day}<span class="day-date">${d.date}</span></div>
                        <div class="day-emoji">${pickEmoji(d.condition)}</div>
                        <div class="day-rain">💧 ${d.rain_chance}%</div>
                        <div class="day-low">${formatTempShort(d.low_c)}</div>
                        <div class="temp-bar-track">
                            <div class="temp-bar-fill" style="left: ${leftPct.toFixed(1)}%; width: ${widthPct.toFixed(1)}%;"></div>
                        </div>
                        <div class="day-high">${formatTempShort(d.high_c)}</div>
                    </div>
                `;
            })
            .join('');

        dailyListEl.querySelectorAll('.day-row').forEach((row) => {
            row.addEventListener('click', () => {
                selectedDayIndex = Number(row.dataset.day);
                dailyListEl.querySelectorAll('.day-row').forEach((r, i) => {
                    r.classList.toggle('active', i === selectedDayIndex);
                });
                const chosen = days[selectedDayIndex];
                selectedDayPill.textContent = `${chosen.day}: ${chosen.condition}, High ${formatTempShort(chosen.high_c)} / Low ${formatTempShort(chosen.low_c)}, Rain ${chosen.rain_chance}%`;
            });
        });

        if (days[selectedDayIndex]) {
            const chosen = days[selectedDayIndex];
            selectedDayPill.textContent = `${chosen.day}: ${chosen.condition}, High ${formatTempShort(chosen.high_c)} / Low ${formatTempShort(chosen.low_c)}`;
        }
    }

    function renderAll(w) {
        if (!w || !w.success) {
            errorBox.textContent = (w && w.error) || 'Could not load weather data.';
            errorBox.style.display = 'block';
            dashboardGrid.style.display = 'none';
            return;
        }

        currentWeather = w;
        selectedHourIndex = 0;
        selectedDayIndex = 0;

        errorBox.style.display = 'none';
        dashboardGrid.style.display = 'grid';

        renderHero(w);
        renderHourly(w);
        renderDaily(w);
        WeatherMap.focusLocation(w);
    }

    async function fetchWeather(queryStr) {
        searchBtn.textContent = 'Loading...';
        searchBtn.disabled = true;

        try {
            const res = await fetch(`index.php?action=fetch&${queryStr}`);
            const data = await res.json();
            if (data.success && data.city) {
                cityInput.value = data.city;
            }
            renderAll(data);
        } catch (err) {
            errorBox.textContent = 'Connection error. Make sure the PHP server is running.';
            errorBox.style.display = 'block';
        } finally {
            searchBtn.textContent = 'Search';
            searchBtn.disabled = false;
        }
    }

    // Event Listeners
    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const city = cityInput.value.trim();
        if (city) fetchWeather('city=' + encodeURIComponent(city));
    });

    document.querySelectorAll('.chip').forEach((btn) => {
        btn.addEventListener('click', () => {
            const city = btn.dataset.city;
            cityInput.value = city;
            fetchWeather('city=' + encodeURIComponent(city));
        });
    });

    document.querySelectorAll('.unit-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            unit = btn.dataset.unit;
            document.querySelectorAll('.unit-btn').forEach((b) => b.classList.toggle('active', b === btn));
            WeatherChart.setUnit(unit);
            WeatherMap.setUnit(unit);
            renderHero(currentWeather);
            renderHourly(currentWeather);
            renderDaily(currentWeather);
        });
    });

    document.querySelectorAll('.chart-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.chart-tab').forEach((t) => t.classList.toggle('active', t === tab));
            WeatherChart.setMetric(tab.dataset.metric);
        });
    });

    timelineSlider.addEventListener('input', () => {
        selectHour(Number(timelineSlider.value));
    });

    document.querySelectorAll('.sky-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.sky-btn').forEach((b) => b.classList.toggle('active', b === btn));
            skyOverride = btn.dataset.sky;
            if (skyOverride === 'auto') {
                WeatherBackground.setWeatherType(currentWeather.condition);
            } else {
                WeatherBackground.setWeatherType(skyOverride);
            }
        });
    });

    // Initialize Map & Dashboard on Page Load
    WeatherMap.init(
        mapCities,
        (city) => {
            cityInput.value = city;
            fetchWeather('city=' + encodeURIComponent(city));
        },
        (lat, lon) => {
            fetchWeather(`lat=${lat.toFixed(4)}&lon=${lon.toFixed(4)}`);
        }
    );

    renderAll(currentWeather);
})();
