/**
 * assets/js/app.js
 * ---------------------------------------------------------
 * Main Dashboard Controller in JS:
 * Coordinates search + autocomplete, °C/°F unit switching,
 * pinned favorites, weather alerts, SVG compass & gauges,
 * city-vs-city comparison, Web Audio ambient sound, and
 * the "+ Add City" modal (saved via PHP).
 */

(() => {
    const initialWeatherEl = document.getElementById('initial-weather-data');
    const mapCitiesEl = document.getElementById('map-cities-data');

    let currentWeather = JSON.parse(initialWeatherEl.textContent || '{}');
    let mapCities = JSON.parse(mapCitiesEl.textContent || '[]');
    let compareWeather = null;

    let unit = currentWeather.default_unit || 'C';
    let selectedHourIndex = 0;
    let selectedDayIndex = 0;
    let skyOverride = 'auto';

    // DOM Elements
    const searchForm = document.getElementById('search-form');
    const cityInput = document.getElementById('city-input');
    const searchBtn = document.getElementById('search-btn');
    const autocompleteList = document.getElementById('autocomplete-list');
    const errorBox = document.getElementById('error-box');
    const dashboardGrid = document.getElementById('dashboard-grid');
    const alertsContainer = document.getElementById('alerts-container');
    const favoritesBar = document.getElementById('favorites-bar');
    const pinCityBtn = document.getElementById('pin-city-btn');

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

    const compassNeedleEl = document.getElementById('compass-needle');
    const compassLabelEl = document.getElementById('compass-label');
    const humidityArcEl = document.getElementById('humidity-arc');
    const humidityGaugeValEl = document.getElementById('humidity-gauge-val');
    const aqiArcEl = document.getElementById('aqi-arc');
    const aqiGaugeValEl = document.getElementById('aqi-gauge-val');

    const sunriseEl = document.getElementById('sunrise-time');
    const sunsetEl = document.getElementById('sunset-time');
    const sunDotEl = document.getElementById('sun-dot');

    const compareSelect = document.getElementById('compare-select');
    const compareSummary = document.getElementById('compare-summary');
    const timelineSlider = document.getElementById('timeline-slider');
    const scrubberBadge = document.getElementById('scrubber-badge');
    const timelineInfoEl = document.getElementById('timeline-selected-info');
    const hourlyStripEl = document.getElementById('hourly-strip');

    const dailyListEl = document.getElementById('daily-list');
    const selectedDayPill = document.getElementById('selected-day-pill');

    const soundToggleBtn = document.getElementById('sound-toggle-btn');
    const openAddCityBtn = document.getElementById('open-add-city-btn');
    const addCityModal = document.getElementById('add-city-modal');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const addCityForm = document.getElementById('add-city-form');

    // ---------------- Web Audio Ambient Sound ----------------
    const AmbientAudio = (() => {
        let audioCtx = null;
        let activeNodes = [];
        let activeTimers = [];
        let enabled = false;

        function stop() {
            activeTimers.forEach((id) => clearInterval(id));
            activeTimers = [];
            activeNodes.forEach((n) => {
                try { if (n.stop) n.stop(); } catch (_) {}
                try { n.disconnect(); } catch (_) {}
            });
            activeNodes = [];
        }

        function playChime(freq, duration = 1.6, volume = 0.08) {
            if (!audioCtx || !enabled) return;
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.value = freq;

            const now = audioCtx.currentTime;
            gain.gain.setValueAtTime(0.001, now);
            gain.gain.exponentialRampToValueAtTime(volume, now + 0.08);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start(now);
            osc.stop(now + duration);
        }

        function playBirdChirp() {
            if (!audioCtx || !enabled) return;
            const chirps = 2 + Math.floor(Math.random() * 2);
            const baseStart = audioCtx.currentTime;

            for (let i = 0; i < chirps; i++) {
                const start = baseStart + i * 0.14;
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                const f1 = 2300 + Math.random() * 900;
                const f2 = f1 + 700 + Math.random() * 600;

                osc.type = 'sine';
                osc.frequency.setValueAtTime(f1, start);
                osc.frequency.exponentialRampToValueAtTime(f2, start + 0.05);
                osc.frequency.exponentialRampToValueAtTime(f1 * 0.9, start + 0.1);

                gain.gain.setValueAtTime(0.001, start);
                gain.gain.exponentialRampToValueAtTime(0.06, start + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.11);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(start);
                osc.stop(start + 0.12);
            }
        }

        function playOwlHoot() {
            if (!audioCtx || !enabled) return;
            // Classic "hoo... hoo-hooo" owl pattern (audible on laptop speakers)
            const pattern = [
                { offset: 0.0, dur: 0.38, freq: 540 },
                { offset: 0.65, dur: 0.22, freq: 580 },
                { offset: 0.94, dur: 0.58, freq: 490 }
            ];
            const baseStart = audioCtx.currentTime;

            pattern.forEach((p) => {
                const start = baseStart + p.offset;
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();

                osc.type = 'triangle';
                osc.frequency.setValueAtTime(p.freq, start);
                osc.frequency.exponentialRampToValueAtTime(p.freq * 0.9, start + p.dur);

                gain.gain.setValueAtTime(0.001, start);
                gain.gain.exponentialRampToValueAtTime(0.18, start + 0.06);
                gain.gain.exponentialRampToValueAtTime(0.0001, start + p.dur);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(start);
                osc.stop(start + p.dur + 0.02);
            });
        }

        function playCrickets() {
            if (!audioCtx || !enabled) return;
            const baseStart = audioCtx.currentTime;
            for (let i = 0; i < 4; i++) {
                const start = baseStart + i * 0.07;
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(4200, start);

                gain.gain.setValueAtTime(0.001, start);
                gain.gain.exponentialRampToValueAtTime(0.055, start + 0.015);
                gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.045);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(start);
                osc.stop(start + 0.05);
            }
        }

        async function start(condition) {
            stop();
            if (!enabled) return;

            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            if (!audioCtx) audioCtx = new AudioCtx();
            if (audioCtx.state === 'suspended') {
                await audioCtx.resume();
            }

            const cond = (condition || '').toLowerCase();

            // 2-second looping noise buffer for rain / wind
            const bufferSize = audioCtx.sampleRate * 2;
            const buffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
            const output = buffer.getChannelData(0);
            for (let i = 0; i < bufferSize; i++) {
                output[i] = Math.random() * 2 - 1;
            }

            const noise = audioCtx.createBufferSource();
            noise.buffer = buffer;
            noise.loop = true;

            const filter = audioCtx.createBiquadFilter();
            const gain = audioCtx.createGain();

            if (cond.includes('rain') || cond.includes('thunder')) {
                filter.type = 'bandpass';
                filter.frequency.value = 1400;
                filter.Q.value = 0.7;
                gain.gain.value = 0.16;

                if (cond.includes('thunder')) {
                    const thunderTimer = setInterval(() => {
                        if (!enabled) return;
                        playChime(65, 2.2, 0.18);
                    }, 4500);
                    activeTimers.push(thunderTimer);
                }
            } else if (cond.includes('night')) {
                filter.type = 'lowpass';
                filter.frequency.value = 550;
                gain.gain.value = 0.09;

                playOwlHoot();
                setTimeout(() => { if (enabled) playCrickets(); }, 1600);

                const owlTimer = setInterval(() => {
                    if (!enabled) return;
                    playOwlHoot();
                }, 4200);
                const cricketTimer = setInterval(() => {
                    if (!enabled) return;
                    playCrickets();
                }, 2100);
                activeTimers.push(owlTimer, cricketTimer);
            } else if (cond.includes('snow')) {
                filter.type = 'bandpass';
                filter.frequency.value = 780;
                filter.Q.value = 0.9;
                gain.gain.value = 0.11;

                // Soft icy crystal bell chimes + winter breeze
                const iceNotes = [1046.5, 1318.5, 1567.98, 1174.66];
                let idx = 0;
                playChime(iceNotes[0], 1.8, 0.045);
                const snowTimer = setInterval(() => {
                    if (!enabled) return;
                    idx = (idx + 1) % iceNotes.length;
                    playChime(iceNotes[idx], 1.8, 0.045);
                }, 2200);
                activeTimers.push(snowTimer);
            } else if (cond.includes('clear') || cond.includes('sun')) {
                filter.type = 'lowpass';
                filter.frequency.value = 480;
                gain.gain.value = 0.045;

                // Birds chirping for clear day
                playBirdChirp();
                const birdTimer = setInterval(() => {
                    if (!enabled) return;
                    playBirdChirp();
                }, 2000);
                activeTimers.push(birdTimer);
            } else {
                // Clouds / Snow / Wind: modulated breeze
                filter.type = 'lowpass';
                filter.frequency.value = 520;
                gain.gain.value = 0.13;

                const lfo = audioCtx.createOscillator();
                const lfoGain = audioCtx.createGain();
                lfo.frequency.value = 0.25;
                lfoGain.gain.value = 220;
                lfo.connect(lfoGain);
                lfoGain.connect(filter.frequency);
                lfo.start();
                activeNodes.push(lfo, lfoGain);
            }

            noise.connect(filter);
            filter.connect(gain);
            gain.connect(audioCtx.destination);
            noise.start();

            activeNodes.push(noise, filter, gain);
        }

        function toggle(condition) {
            enabled = !enabled;
            soundToggleBtn.classList.toggle('active', enabled);
            soundToggleBtn.textContent = enabled ? '🔊 Sound On' : '🔇 Sound';
            if (enabled) start(condition);
            else stop();
        }

        function update(condition) {
            if (enabled) start(condition);
        }

        return { toggle, update };
    })();

    // ---------------- Helpers ----------------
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

    // ---------------- Favorites (localStorage) ----------------
    function getFavorites() {
        try {
            return JSON.parse(localStorage.getItem('weathercast_favorites') || '[]');
        } catch {
            return [];
        }
    }

    function saveFavorites(list) {
        localStorage.setItem('weathercast_favorites', JSON.stringify(list));
    }

    function renderFavorites() {
        const favs = getFavorites();
        const isCurrentPinned = currentWeather.city && favs.includes(currentWeather.city);
        pinCityBtn.classList.toggle('pinned', !!isCurrentPinned);
        pinCityBtn.textContent = isCurrentPinned ? '★ Pinned' : '☆ Pin';

        if (!favs.length) {
            favoritesBar.style.display = 'none';
            return;
        }

        favoritesBar.style.display = 'flex';
        favoritesBar.innerHTML = `<span class="toolbar-label">Pinned:</span>` + favs
            .map((city) => `<button type="button" class="fav-chip" data-city="${city}">⭐ ${city}</button>`)
            .join('');

        favoritesBar.querySelectorAll('.fav-chip').forEach((btn) => {
            btn.addEventListener('click', () => {
                cityInput.value = btn.dataset.city;
                fetchWeather('city=' + encodeURIComponent(btn.dataset.city));
            });
        });
    }

    // ---------------- Alerts ----------------
    function renderAlerts(alerts) {
        if (!alerts || !alerts.length) {
            alertsContainer.innerHTML = '';
            return;
        }

        alertsContainer.innerHTML = alerts
            .map((a, idx) => `
                <div class="alert-banner alert-${a.level}" data-alert="${idx}">
                    <div><strong>${a.icon} ${a.title}:</strong> ${a.text}</div>
                    <button type="button" class="alert-dismiss" aria-label="Dismiss">&times;</button>
                </div>
            `)
            .join('');

        alertsContainer.querySelectorAll('.alert-dismiss').forEach((btn) => {
            btn.addEventListener('click', () => btn.closest('.alert-banner').remove());
        });
    }

    // ---------------- Gauges & Sun Arc ----------------
    function updateGauges(w) {
        const deg = w.wind_deg || 0;
        compassNeedleEl.setAttribute('transform', `rotate(${deg} 50 50)`);
        compassLabelEl.textContent = `${w.wind_dir || 'N'} • ${w.wind_kmh} km/h`;

        const arcLen = 119.4;
        const humPct = Math.max(0, Math.min(100, w.humidity || 0)) / 100;
        humidityArcEl.setAttribute('stroke-dashoffset', (arcLen * (1 - humPct)).toFixed(1));
        humidityGaugeValEl.textContent = `${w.humidity}%`;

        const aqiPct = Math.max(0, Math.min(200, w.aqi || 0)) / 200;
        aqiArcEl.setAttribute('stroke-dashoffset', (arcLen * (1 - aqiPct)).toFixed(1));
        aqiArcEl.setAttribute('stroke', w.aqi <= 50 ? '#66bb6a' : (w.aqi <= 100 ? '#ffd166' : '#ef5350'));
        aqiGaugeValEl.textContent = `${w.aqi} (${w.aqi_label})`;
    }

    function updateSunArc(sunriseStr, sunsetStr, localMinutes) {
        sunriseEl.textContent = sunriseStr;
        sunsetEl.textContent = sunsetStr;

        let nowMins;
        if (typeof localMinutes === 'number' && !Number.isNaN(localMinutes)) {
            nowMins = localMinutes;
        } else {
            const now = new Date();
            nowMins = now.getHours() * 60 + now.getMinutes();
        }
        const [srH, srM] = sunriseStr.split(':').map(Number);
        const [ssH, ssM] = sunsetStr.split(':').map(Number);
        const startMins = srH * 60 + srM;
        const endMins = ssH * 60 + ssM;

        let t = (nowMins - startMins) / Math.max(1, endMins - startMins);
        t = Math.max(0, Math.min(1, t));

        const x = (1 - t) * (1 - t) * 20 + 2 * (1 - t) * t * 150 + t * t * 280;
        const y = (1 - t) * (1 - t) * 75 + 2 * (1 - t) * t * -10 + t * t * 75;
        sunDotEl.setAttribute('cx', x.toFixed(1));
        sunDotEl.setAttribute('cy', y.toFixed(1));
    }

    // ---------------- Compare Dropdown ----------------
    function populateCompareDropdown() {
        const currentOpt = compareSelect.value;
        compareSelect.innerHTML = '<option value="">None</option>' + mapCities
            .map((c) => `<option value="${c.city}">${c.city} (${c.country})</option>`)
            .join('');
        compareSelect.value = currentOpt;
    }

    function renderCompareSummary() {
        if (!compareWeather) {
            compareSummary.style.display = 'none';
            WeatherChart.setCompare(null, '');
            return;
        }

        const diff = currentWeather.temp_c - compareWeather.temp_c;
        const diffText = diff === 0
            ? 'Same temperature'
            : `${currentWeather.city} is ${Math.abs(diff)}°C ${diff > 0 ? 'warmer' : 'cooler'}`;

        compareSummary.style.display = 'flex';
        compareSummary.innerHTML = `
            <div><span class="legend-dot" style="background:#ffd166;"></span><strong>${currentWeather.city}:</strong> ${formatTemp(currentWeather.temp_c)}, ${currentWeather.humidity}% hum</div>
            <div><span class="legend-dot" style="background:#ff8a65;"></span><strong>${compareWeather.city}:</strong> ${formatTemp(compareWeather.temp_c)}, ${compareWeather.humidity}% hum</div>
            <div><strong>Insight:</strong> ${diffText}</div>
        `;
        WeatherChart.setCompare(compareWeather.hourly, compareWeather.city);
    }

    // ---------------- Render Sections ----------------
    function renderHero(w) {
        cityNameEl.textContent = w.country && w.country !== 'LOCAL' ? `${w.city}, ${w.country}` : w.city;
        cityMetaEl.textContent = `Local Time: ${w.local_time || '--'} • Local PHP Engine`;

        weatherEmojiEl.textContent = w.is_night && w.condition === 'Clear' ? '🌙' : pickEmoji(w.condition);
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

        updateGauges(w);
        updateSunArc(w.sunrise, w.sunset, w.local_minutes);
        renderAlerts(w.alerts);
        renderFavorites();

        if (skyOverride === 'auto') {
            WeatherBackground.setWeatherType(w.condition, !!w.is_night);
            AmbientAudio.update(w.is_night ? 'Night' : w.condition);
        } else {
            AmbientAudio.update(skyOverride);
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
            el.addEventListener('click', () => selectHour(Number(el.dataset.idx)));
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

        if (redrawChart) WeatherChart.setSelectedHour(idx);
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
        renderCompareSummary();
        WeatherMap.focusLocation(w);
    }

    async function fetchWeather(queryStr) {
        searchBtn.textContent = 'Loading...';
        searchBtn.disabled = true;

        try {
            const res = await fetch(`index.php?action=fetch&${queryStr}`);
            const data = await res.json();
            if (data.success && data.city) cityInput.value = data.city;
            renderAll(data);
        } catch {
            errorBox.textContent = 'Connection error. Make sure the PHP server is running.';
            errorBox.style.display = 'block';
        } finally {
            searchBtn.textContent = 'Search';
            searchBtn.disabled = false;
        }
    }

    // ---------------- Event Listeners ----------------
    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        autocompleteList.style.display = 'none';
        const city = cityInput.value.trim();
        if (city) fetchWeather('city=' + encodeURIComponent(city));
    });

    // Search Autocomplete
    cityInput.addEventListener('input', () => {
        const q = cityInput.value.trim().toLowerCase();
        if (!q) {
            autocompleteList.style.display = 'none';
            return;
        }
        const matches = mapCities.filter((c) => c.city.toLowerCase().includes(q)).slice(0, 6);
        if (!matches.length) {
            autocompleteList.style.display = 'none';
            return;
        }
        autocompleteList.innerHTML = matches
            .map((c) => `<div class="autocomplete-item" data-city="${c.city}"><span>${c.city}, ${c.country}</span><span>${formatTemp(c.temp_c)} ${pickEmoji(c.condition)}</span></div>`)
            .join('');
        autocompleteList.style.display = 'block';

        autocompleteList.querySelectorAll('.autocomplete-item').forEach((item) => {
            item.addEventListener('click', () => {
                cityInput.value = item.dataset.city;
                autocompleteList.style.display = 'none';
                fetchWeather('city=' + encodeURIComponent(item.dataset.city));
            });
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-wrap')) autocompleteList.style.display = 'none';
    });

    document.querySelectorAll('.chip').forEach((btn) => {
        btn.addEventListener('click', () => {
            cityInput.value = btn.dataset.city;
            fetchWeather('city=' + encodeURIComponent(btn.dataset.city));
        });
    });

    pinCityBtn.addEventListener('click', () => {
        if (!currentWeather.city) return;
        let favs = getFavorites();
        if (favs.includes(currentWeather.city)) {
            favs = favs.filter((c) => c !== currentWeather.city);
        } else {
            favs.push(currentWeather.city);
        }
        saveFavorites(favs);
        renderFavorites();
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
            renderCompareSummary();
        });
    });

    document.querySelectorAll('.chart-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.chart-tab').forEach((t) => t.classList.toggle('active', t === tab));
            WeatherChart.setMetric(tab.dataset.metric);
        });
    });

    compareSelect.addEventListener('change', async () => {
        const target = compareSelect.value;
        if (!target) {
            compareWeather = null;
            renderCompareSummary();
            return;
        }
        const res = await fetch('index.php?action=fetch&city=' + encodeURIComponent(target));
        const data = await res.json();
        compareWeather = data.success ? data : null;
        renderCompareSummary();
    });

    timelineSlider.addEventListener('input', () => {
        selectHour(Number(timelineSlider.value));
    });

    document.querySelectorAll('.sky-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.sky-btn').forEach((b) => b.classList.toggle('active', b === btn));
            skyOverride = btn.dataset.sky;
            if (skyOverride === 'auto') {
                WeatherBackground.setWeatherType(currentWeather.condition, !!currentWeather.is_night);
                AmbientAudio.update(currentWeather.is_night ? 'Night' : currentWeather.condition);
            } else if (skyOverride === 'Night') {
                WeatherBackground.setWeatherType('Night', true);
                AmbientAudio.update('Night');
            } else {
                WeatherBackground.setWeatherType(skyOverride, false);
                AmbientAudio.update(skyOverride);
            }
        });
    });

    soundToggleBtn.addEventListener('click', () => {
        const activeCond = skyOverride === 'auto'
            ? (currentWeather.is_night ? 'Night' : currentWeather.condition)
            : skyOverride;
        AmbientAudio.toggle(activeCond);
    });

    // Add Custom City Modal
    openAddCityBtn.addEventListener('click', () => { addCityModal.style.display = 'flex'; });
    closeModalBtn.addEventListener('click', () => { addCityModal.style.display = 'none'; });
    addCityModal.addEventListener('click', (e) => {
        if (e.target === addCityModal) addCityModal.style.display = 'none';
    });

    addCityForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(addCityForm);
        const payload = Object.fromEntries(formData.entries());

        const res = await fetch('index.php?action=add_city', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            if (Array.isArray(data.map_cities)) {
                mapCities = data.map_cities;
                WeatherMap.updatePins(mapCities);
                populateCompareDropdown();
            }
            cityInput.value = data.city;
            addCityModal.style.display = 'none';
            addCityForm.reset();
            renderAll(data);
        }
    });

    // Init
    populateCompareDropdown();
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
