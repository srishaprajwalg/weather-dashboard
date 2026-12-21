<?php
/**
 * views/dashboard.php
 * ---------------------------------------------------------
 * VIEW (What the User Sees):
 * Google Weather-inspired Dashboard with animated day/night
 * sky, interactive map, 24h chart & comparison, SVG gauges &
 * compass, alerts, favorites, Web Audio sound, and Add City modal.
 */

$isSuccess = $weather['success'] ?? false;
$conditionClass = 'theme-clouds';
if ($isSuccess) {
    $cond = strtolower($weather['condition']);
    if (!empty($weather['is_night'])) {
        $conditionClass = 'theme-night';
    } else {
        $conditionClass = match (true) {
            str_contains($cond, 'thunder') => 'theme-thunderstorm',
            str_contains($cond, 'rain')    => 'theme-rain',
            str_contains($cond, 'snow')    => 'theme-snow',
            str_contains($cond, 'clear')   => 'theme-clear',
            default                        => 'theme-clouds',
        };
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WeatherCast — Google-Style Weather Dashboard</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?php echo htmlspecialchars($conditionClass); ?>">

    <canvas id="weather-bg-canvas" aria-hidden="true"></canvas>

    <div class="app-shell">
        <!-- Top Google-style Navigation & Search Bar -->
        <header class="topbar glass-card">
            <div class="brand">
                <span class="brand-icon">🌤️</span>
                <div>
                    <h1>WeatherCast</h1>
                    <span class="brand-sub">Pure PHP • Local Weather Engine</span>
                </div>
            </div>

            <div class="search-wrap">
                <form id="search-form" class="search-pill" method="GET" action="index.php">
                    <span class="search-icon">🔍</span>
                    <input
                        type="text"
                        id="city-input"
                        name="city"
                        placeholder="Search any city (e.g. Bangalore, Tokyo, Reykjavik)..."
                        value="<?php echo htmlspecialchars($isSuccess ? $weather['city'] : $searchedCity); ?>"
                        autocomplete="off"
                        required
                    >
                    <button type="submit" id="search-btn">Search</button>
                </form>
                <div id="autocomplete-list" class="autocomplete-list" style="display: none;"></div>
            </div>

            <div class="topbar-controls">
                <button type="button" id="sound-toggle-btn" class="icon-pill-btn" title="Toggle Ambient Weather Sound">🔇 Sound</button>
                <button type="button" id="open-add-city-btn" class="icon-pill-btn">+ Add City</button>
                <div class="unit-toggle" role="group" aria-label="Temperature Unit">
                    <button type="button" class="unit-btn active" data-unit="C">°C</button>
                    <button type="button" class="unit-btn" data-unit="F">°F</button>
                </div>
            </div>
        </header>

        <!-- Quick Cities + Examiner Weather Animation Switcher -->
        <section class="toolbar-row">
            <div class="quick-cities">
                <span class="toolbar-label">Cities:</span>
                <button type="button" class="chip" data-city="Bangalore">Bangalore</button>
                <button type="button" class="chip" data-city="Delhi">Delhi</button>
                <button type="button" class="chip" data-city="Mumbai">Mumbai</button>
                <button type="button" class="chip" data-city="London">London</button>
                <button type="button" class="chip" data-city="Tokyo">Tokyo</button>
                <button type="button" class="chip" data-city="Singapore">⛈️ Singapore</button>
                <button type="button" class="chip" data-city="Reykjavik">❄️ Reykjavik</button>
            </div>

            <div class="sky-preview">
                <span class="toolbar-label">Sky:</span>
                <button type="button" class="sky-btn active" data-sky="auto">Auto</button>
                <button type="button" class="sky-btn" data-sky="Clear">☀️ Sun</button>
                <button type="button" class="sky-btn" data-sky="Clouds">⛅ Clouds</button>
                <button type="button" class="sky-btn" data-sky="Rain">🌧️ Rain</button>
                <button type="button" class="sky-btn" data-sky="Thunderstorm">⛈️ Storm</button>
                <button type="button" class="sky-btn" data-sky="Snow">❄️ Snow</button>
                <button type="button" class="sky-btn" data-sky="Night">🌙 Night</button>
            </div>
        </section>

        <!-- Pinned Favorites Bar -->
        <section id="favorites-bar" class="favorites-bar" style="display: none;"></section>

        <!-- Smart Weather Alert Banners -->
        <section id="alerts-container" class="alerts-container"></section>

        <!-- Error Banner -->
        <div id="error-box" class="error-box" style="<?php echo !$isSuccess ? '' : 'display: none;'; ?>">
            <?php echo htmlspecialchars($weather['error'] ?? ''); ?>
        </div>

        <!-- Main Google-Style Bento Grid -->
        <main id="dashboard-grid" class="dashboard-grid" style="<?php echo $isSuccess ? '' : 'display: none;'; ?>">

            <!-- 1. Hero Current Weather Card -->
            <section class="glass-card hero-card">
                <div class="hero-top">
                    <div>
                        <h2 id="city-name" class="hero-city">--</h2>
                        <p id="city-meta" class="hero-meta">--</p>
                    </div>
                    <div class="hero-actions">
                        <button type="button" id="pin-city-btn" class="pin-btn">☆ Pin</button>
                        <span id="live-badge" class="live-badge">● Local Engine</span>
                    </div>
                </div>

                <div class="hero-main">
                    <div class="hero-temp-wrap">
                        <span id="weather-emoji" class="hero-emoji">⛅</span>
                        <span id="temperature" class="hero-temp">--°</span>
                    </div>
                    <div class="hero-desc-wrap">
                        <p id="weather-description" class="hero-desc">--</p>
                        <p id="high-low-today" class="hero-hl">H: --°  L: --°</p>
                    </div>
                </div>

                <div id="advice-list" class="advice-list"></div>

                <!-- 6 Metric Mini-Cards -->
                <div class="metrics-grid">
                    <div class="metric-tile">
                        <span class="metric-label">🌡️ Feels Like</span>
                        <strong id="feels-like" class="metric-val">--</strong>
                    </div>
                    <div class="metric-tile">
                        <span class="metric-label">💧 Humidity</span>
                        <strong id="humidity" class="metric-val">--</strong>
                    </div>
                    <div class="metric-tile">
                        <span class="metric-label">💨 Wind</span>
                        <strong id="wind-speed" class="metric-val">--</strong>
                    </div>
                    <div class="metric-tile">
                        <span class="metric-label">🧭 Pressure</span>
                        <strong id="pressure" class="metric-val">--</strong>
                    </div>
                    <div class="metric-tile">
                        <span class="metric-label">🍃 Air Quality</span>
                        <strong id="aqi-val" class="metric-val">--</strong>
                    </div>
                    <div class="metric-tile">
                        <span class="metric-label">☀️ UV Index</span>
                        <strong id="uv-val" class="metric-val">--</strong>
                    </div>
                </div>

                <!-- SVG Wind Compass + Semi-Circular Gauges -->
                <div class="gauges-row">
                    <div class="gauge-card">
                        <span class="gauge-title">🧭 Wind Compass</span>
                        <svg viewBox="0 0 100 100" class="compass-svg" aria-label="Wind Compass">
                            <circle cx="50" cy="50" r="42" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="2"/>
                            <text x="50" y="16" text-anchor="middle" fill="rgba(255,255,255,0.8)" font-size="9" font-weight="bold">N</text>
                            <text x="86" y="53" text-anchor="middle" fill="rgba(255,255,255,0.65)" font-size="8">E</text>
                            <text x="50" y="91" text-anchor="middle" fill="rgba(255,255,255,0.65)" font-size="8">S</text>
                            <text x="14" y="53" text-anchor="middle" fill="rgba(255,255,255,0.65)" font-size="8">W</text>
                            <g id="compass-needle" transform="rotate(0 50 50)">
                                <polygon points="50,18 55,50 50,45 45,50" fill="#ffd166"/>
                                <polygon points="50,82 55,50 50,55 45,50" fill="rgba(255,255,255,0.45)"/>
                            </g>
                            <circle cx="50" cy="50" r="4" fill="#ffffff"/>
                        </svg>
                        <span id="compass-label" class="gauge-val">--</span>
                    </div>

                    <div class="gauge-card">
                        <span class="gauge-title">💧 Humidity</span>
                        <svg viewBox="0 0 100 60" class="semi-gauge-svg">
                            <path d="M 12 52 A 38 38 0 0 1 88 52" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="8" stroke-linecap="round"/>
                            <path id="humidity-arc" d="M 12 52 A 38 38 0 0 1 88 52" fill="none" stroke="#4fc3f7" stroke-width="8" stroke-linecap="round" stroke-dasharray="119.4" stroke-dashoffset="60"/>
                        </svg>
                        <span id="humidity-gauge-val" class="gauge-val">--%</span>
                    </div>

                    <div class="gauge-card">
                        <span class="gauge-title">🍃 AQI Meter</span>
                        <svg viewBox="0 0 100 60" class="semi-gauge-svg">
                            <path d="M 12 52 A 38 38 0 0 1 88 52" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="8" stroke-linecap="round"/>
                            <path id="aqi-arc" d="M 12 52 A 38 38 0 0 1 88 52" fill="none" stroke="#66bb6a" stroke-width="8" stroke-linecap="round" stroke-dasharray="119.4" stroke-dashoffset="80"/>
                        </svg>
                        <span id="aqi-gauge-val" class="gauge-val">--</span>
                    </div>
                </div>

                <!-- Sunrise & Sunset Sun Arc -->
                <div class="sun-arc-box">
                    <div class="sun-times">
                        <span>🌅 Sunrise: <strong id="sunrise-time">--:--</strong></span>
                        <span>🌇 Sunset: <strong id="sunset-time">--:--</strong></span>
                    </div>
                    <svg id="sun-arc-svg" viewBox="0 0 300 85" class="sun-arc-svg" aria-label="Sun Path">
                        <path d="M 20 75 Q 150 -10 280 75" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="3" stroke-dasharray="5,5"/>
                        <path id="sun-progress-arc" d="M 20 75 Q 150 -10 280 75" fill="none" stroke="#ffd166" stroke-width="3"/>
                        <circle id="sun-dot" cx="150" cy="32" r="8" fill="#ffd166" stroke="#ffffff" stroke-width="2"/>
                    </svg>
                </div>
            </section>

            <!-- 2. Interactive Map Card -->
            <section class="glass-card map-card">
                <div class="card-header">
                    <div>
                        <h3>🗺️ Interactive Weather Map</h3>
                        <p class="card-sub">Click any city pin or anywhere on the map to check weather</p>
                    </div>
                    <span id="coords-badge" class="coords-badge">--°, --°</span>
                </div>
                <div id="weather-map" class="weather-map"></div>
            </section>

            <!-- 3. Hourly Chart, City Comparison & Interactive Timeline Card -->
            <section class="glass-card timeline-card span-2">
                <div class="card-header">
                    <div>
                        <h3>📈 24-Hour Forecast, Timeline &amp; City Compare</h3>
                        <p id="timeline-selected-info" class="card-sub">Hover the chart or drag the timeline slider</p>
                    </div>
                    <div class="chart-controls-wrap">
                        <div class="compare-box">
                            <label for="compare-select">⚖️ Compare:</label>
                            <select id="compare-select">
                                <option value="">None</option>
                            </select>
                        </div>
                        <div class="chart-tabs" role="tablist">
                            <button type="button" class="chart-tab active" data-metric="temp">🌡️ Temp</button>
                            <button type="button" class="chart-tab" data-metric="rain">🌧️ Rain %</button>
                            <button type="button" class="chart-tab" data-metric="wind">💨 Wind</button>
                        </div>
                    </div>
                </div>

                <!-- Side-by-side comparison summary strip (shown when comparing) -->
                <div id="compare-summary" class="compare-summary" style="display: none;"></div>

                <div class="chart-wrapper">
                    <canvas id="hourly-chart"></canvas>
                    <div id="chart-tooltip" class="chart-tooltip" style="display: none;"></div>
                </div>

                <div class="scrubber-row">
                    <span class="scrubber-label">⏱️ Timeline:</span>
                    <input type="range" id="timeline-slider" min="0" max="23" value="0" aria-label="Hour Timeline Slider">
                    <span id="scrubber-badge" class="scrubber-badge">Now</span>
                </div>

                <div id="hourly-strip" class="hourly-strip"></div>
            </section>

            <!-- 4. 7-Day Weather Prediction Card -->
            <section class="glass-card forecast-card span-2">
                <div class="card-header">
                    <div>
                        <h3>📅 7-Day Weather Prediction</h3>
                        <p class="card-sub">Click any day to view its detailed prediction</p>
                    </div>
                    <div id="selected-day-pill" class="selected-day-pill">Today</div>
                </div>

                <div id="daily-list" class="daily-list"></div>
            </section>

        </main>

        <footer class="footer">
            WeatherCast • Built with pure HTML, CSS, JavaScript &amp; PHP (No Python, No ML, No External Weather API)
        </footer>
    </div>

    <!-- Add Custom City Modal (PHP + JSON) -->
    <div id="add-city-modal" class="modal-backdrop" style="display: none;">
        <div class="modal-card glass-card">
            <div class="modal-header">
                <h3>➕ Add Custom City</h3>
                <button type="button" id="close-modal-btn" class="close-modal-btn">&times;</button>
            </div>
            <p class="modal-sub">Saved directly to <code>data/custom_cities.json</code> via PHP!</p>
            <form id="add-city-form" class="add-city-form">
                <div class="form-row">
                    <label>City Name *
                        <input type="text" name="city" placeholder="e.g. Mysore" required>
                    </label>
                    <label>Country Code
                        <input type="text" name="country" value="IN" maxlength="4">
                    </label>
                </div>
                <div class="form-row">
                    <label>Temperature (°C)
                        <input type="number" name="temp" value="25" min="-40" max="55" required>
                    </label>
                    <label>Condition
                        <select name="condition">
                            <option value="Clear">☀️ Clear</option>
                            <option value="Clouds">⛅ Clouds</option>
                            <option value="Rain">🌧️ Rain</option>
                            <option value="Thunderstorm">⛈️ Thunderstorm</option>
                            <option value="Snow">❄️ Snow</option>
                        </select>
                    </label>
                </div>
                <div class="form-row">
                    <label>Humidity (%)
                        <input type="number" name="humidity" value="60" min="10" max="100">
                    </label>
                    <label>Wind (km/h)
                        <input type="number" name="wind" value="12" min="1" max="120">
                    </label>
                </div>
                <div class="form-row">
                    <label>Latitude
                        <input type="number" step="0.01" name="lat" value="12.30">
                    </label>
                    <label>Longitude
                        <input type="number" step="0.01" name="lon" value="76.64">
                    </label>
                </div>
                <button type="submit" class="save-city-submit">Save &amp; View City</button>
            </form>
        </div>
    </div>

    <script id="initial-weather-data" type="application/json"><?php echo json_encode($weather); ?></script>
    <script id="map-cities-data" type="application/json"><?php echo json_encode($mapCities); ?></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <script src="assets/js/animations.js"></script>
    <script src="assets/js/charts.js"></script>
    <script src="assets/js/map.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
