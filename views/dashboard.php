<?php
/**
 * views/dashboard.php
 * ---------------------------------------------------------
 * VIEW (What the User Sees):
 * Simple, clean HTML layout for the Weather Dashboard.
 * Variables available here from WeatherController:
 *   $weather (array)
 *   $searchedCity (string)
 */

// Helper function to pick a fun emoji for the weather condition
function getWeatherEmoji(string $condition): string
{
    $cond = strtolower($condition);
    if (str_contains($cond, 'clear') || str_contains($cond, 'sun')) {
        return '☀️';
    }
    if (str_contains($cond, 'cloud')) {
        return '⛅';
    }
    if (str_contains($cond, 'rain') || str_contains($cond, 'drizzle')) {
        return '🌧️';
    }
    if (str_contains($cond, 'thunder') || str_contains($cond, 'storm')) {
        return '⛈️';
    }
    if (str_contains($cond, 'snow')) {
        return '❄️';
    }
    return '🌤️';
}

$isSuccess = $weather['success'] ?? false;
$isDemo    = $weather['demo'] ?? false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Simple Weather Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <!-- Page Header -->
        <header class="header">
            <h1>🌤️ My Weather Dashboard</h1>
            <p class="subtitle">Check the weather in any city around the world!</p>
        </header>

        <!-- Demo Mode Banner (only shown if no API key is added yet) -->
        <div id="demo-banner" class="demo-banner" style="<?php echo $isDemo ? '' : 'display: none;'; ?>">
            🧪 <strong>Demo Mode:</strong> Showing sample weather. Add your free API key in <code>.env</code> for live data!
        </div>

        <!-- Search Form -->
        <form id="search-form" class="search-box" method="GET" action="index.php">
            <input
                type="text"
                id="city-input"
                name="city"
                placeholder="Type a city name (e.g. London)..."
                value="<?php echo htmlspecialchars($searchedCity); ?>"
                required
            >
            <button type="submit" id="search-btn">Search</button>
        </form>

        <!-- Quick City Buttons -->
        <div class="quick-cities">
            <span>Try:</span>
            <button type="button" class="city-chip" data-city="London">London</button>
            <button type="button" class="city-chip" data-city="New York">New York</button>
            <button type="button" class="city-chip" data-city="Tokyo">Tokyo</button>
            <button type="button" class="city-chip" data-city="Delhi">Delhi</button>
            <button type="button" class="city-chip" data-city="Paris">Paris</button>
        </div>

        <!-- Error Message Box -->
        <div id="error-box" class="error-box" style="<?php echo !$isSuccess ? '' : 'display: none;'; ?>">
            <?php echo htmlspecialchars($weather['error'] ?? ''); ?>
        </div>

        <!-- Main Weather Card -->
        <main id="weather-card" class="weather-card" style="<?php echo $isSuccess ? '' : 'display: none;'; ?>">
            <div class="city-title">
                <h2 id="city-name">
                    <?php
                    if ($isSuccess) {
                        echo htmlspecialchars($weather['city']);
                        if (!empty($weather['country'])) {
                            echo ', ' . htmlspecialchars($weather['country']);
                        }
                    }
                    ?>
                </h2>
            </div>

            <div class="weather-main">
                <div id="weather-emoji" class="weather-emoji">
                    <?php echo $isSuccess ? getWeatherEmoji($weather['condition']) : '☀️'; ?>
                </div>
                <div id="temperature" class="temperature">
                    <?php echo $isSuccess ? htmlspecialchars($weather['temperature'] . $weather['unit_symbol']) : '--°C'; ?>
                </div>
            </div>

            <p id="weather-description" class="description">
                <?php echo $isSuccess ? htmlspecialchars($weather['description']) : ''; ?>
            </p>

            <!-- 3 Simple Info Boxes -->
            <div class="details-grid">
                <div class="detail-box">
                    <span class="detail-label">🤒 Feels Like</span>
                    <span id="feels-like" class="detail-value">
                        <?php echo $isSuccess ? htmlspecialchars($weather['feels_like'] . $weather['unit_symbol']) : '--'; ?>
                    </span>
                </div>
                <div class="detail-box">
                    <span class="detail-label">💧 Humidity</span>
                    <span id="humidity" class="detail-value">
                        <?php echo $isSuccess ? htmlspecialchars($weather['humidity'] . '%') : '--%'; ?>
                    </span>
                </div>
                <div class="detail-box">
                    <span class="detail-label">💨 Wind Speed</span>
                    <span id="wind-speed" class="detail-value">
                        <?php echo $isSuccess ? htmlspecialchars($weather['wind_speed'] . ' ' . $weather['wind_unit']) : '--'; ?>
                    </span>
                </div>
            </div>
        </main>

        <!-- Simple Footer -->
        <footer class="footer">
            Made with HTML, CSS, JS &amp; PHP • Modular MVC Style
        </footer>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>

