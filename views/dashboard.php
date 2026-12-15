<?php
/**
 * views/dashboard.php
 * ---------------------------------------------------------
 * VIEW (What the User Sees):
 * Google Weather-inspired Dashboard with animated weather
 * background, interactive map, 24h timeline & chart, and
 * 7-day prediction — built with pure HTML, CSS, JS & PHP.
 */

$isSuccess = $weather['success'] ?? false;
$conditionClass = 'theme-clouds';
if ($isSuccess) {
    $cond = strtolower($weather['condition']);
    $conditionClass = match (true) {
        str_contains($cond, 'thunder') => 'theme-thunderstorm',
        str_contains($cond, 'rain')    => 'theme-rain',
        str_contains($cond, 'snow')    => 'theme-snow',
        str_contains($cond, 'clear')   => 'theme-clear',
        default                        => 'theme-clouds',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WeatherCast — Google-Style Weather Dashboard</title>

    <!-- Leaflet Map CSS (OpenStreetMap - No API Key Needed) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?php echo htmlspecialchars($conditionClass); ?>">

    <!-- Full-screen Animated Weather Background -->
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

            <div class="topbar-controls">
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
                <button type="button" class="chip" data-city="New York">New York</button>
                <button type="button" class="chip" data-city="Singapore">⛈️ Singapore</button>
                <button type="button" class="chip" data-city="Reykjavik">❄️ Reykjavik</button>
            </div>

            <div class="sky-preview">
                <span class="toolbar-label">Sky Effect:</span>
                <button type="button" class="sky-btn active" data-sky="auto">Auto</button>
                <button type="button" class="sky-btn" data-sky="Clear">☀️ Sun</button>
                <button type="button" class="sky-btn" data-sky="Clouds">⛅ Clouds</button>
                <button type="button" class="sky-btn" data-sky="Rain">🌧️ Rain</button>
                <button type="button" class="sky-btn" data-sky="Thunderstorm">⛈️ Storm</button>
                <button type="button" class="sky-btn" data-sky="Snow">❄️ Snow</button>
            </div>
        </section>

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
                    <span id="live-badge" class="live-badge">● Local Engine</span>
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

                <!-- Rule-based Smart Advice -->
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

            <!-- 3. Hourly Chart & Interactive Timeline Card (Full Width) -->
            <section class="glass-card timeline-card span-2">
                <div class="card-header">
                    <div>
                        <h3>📈 24-Hour Forecast &amp; Timeline</h3>
                        <p id="timeline-selected-info" class="card-sub">Hover the chart or drag the timeline slider</p>
                    </div>
                    <div class="chart-tabs" role="tablist">
                        <button type="button" class="chart-tab active" data-metric="temp">🌡️ Temperature</button>
                        <button type="button" class="chart-tab" data-metric="rain">🌧️ Rain %</button>
                        <button type="button" class="chart-tab" data-metric="wind">💨 Wind</button>
                    </div>
                </div>

                <!-- Interactive Canvas Chart -->
                <div class="chart-wrapper">
                    <canvas id="hourly-chart"></canvas>
                    <div id="chart-tooltip" class="chart-tooltip" style="display: none;"></div>
                </div>

                <!-- Timeline Scrubber Slider -->
                <div class="scrubber-row">
                    <span class="scrubber-label">⏱️ Timeline:</span>
                    <input type="range" id="timeline-slider" min="0" max="23" value="0" aria-label="Hour Timeline Slider">
                    <span id="scrubber-badge" class="scrubber-badge">Now</span>
                </div>

                <!-- Scrollable Hourly Cards -->
                <div id="hourly-strip" class="hourly-strip"></div>
            </section>

            <!-- 4. 7-Day Weather Prediction Card (Full Width) -->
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

    <!-- Pass initial PHP data safely to JavaScript -->
    <script id="initial-weather-data" type="application/json"><?php echo json_encode($weather); ?></script>
    <script id="map-cities-data" type="application/json"><?php echo json_encode($mapCities); ?></script>

    <!-- Leaflet Map JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <!-- Modular Dashboard Scripts -->
    <script src="assets/js/animations.js"></script>
    <script src="assets/js/charts.js"></script>
    <script src="assets/js/map.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
