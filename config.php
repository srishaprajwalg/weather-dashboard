<?php
/**
 * config.php
 * ---------------------------------------------------------
 * Loads settings from the .env file so your API key stays
 * in one clean, easy-to-edit place!
 */

/**
 * Simple helper to read key=value pairs from a .env file.
 */
function loadEnvFile(string $filePath): array
{
    $values = [];

    if (!file_exists($filePath)) {
        return $values;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return $values;
    }

    foreach ($lines as $line) {
        $line = trim($line);

        // Skip empty lines or comments starting with #
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        // Split into KEY and VALUE at the first '='
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $key   = trim($key);
            $value = trim($value);

            // Remove surrounding quotes if someone wrote "my_key" or 'my_key'
            $value = trim($value, "\"'");

            $values[$key] = $value;
        }
    }

    return $values;
}

// Read settings from .env (if present)
$env = loadEnvFile(__DIR__ . '/.env');

// 1. Weather API key (loaded from .env)
define('WEATHER_API_KEY', $env['WEATHER_API_KEY'] ?? 'YOUR_API_KEY_HERE');

// 2. OpenWeatherMap API endpoint (no need to change this)
define('WEATHER_API_URL', 'https://api.openweathermap.org/data/2.5/weather');

// 3. Default city shown when the page first loads
define('DEFAULT_CITY', $env['DEFAULT_CITY'] ?? 'Bangalore');

// 4. Temperature unit: 'metric' = Celsius (°C), 'imperial' = Fahrenheit (°F)
define('WEATHER_UNITS', $env['WEATHER_UNITS'] ?? 'metric');
