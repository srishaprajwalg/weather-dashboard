<?php
/**
 * models/WeatherModel.php
 * ---------------------------------------------------------
 * MODEL (Data Layer):
 * This file's only job is to fetch weather data from the API
 * and return it as a simple PHP array.
 */

class WeatherModel
{
    private string $apiKey;
    private string $apiUrl;
    private string $units;

    public function __construct()
    {
        $this->apiKey = WEATHER_API_KEY;
        $this->apiUrl = WEATHER_API_URL;
        $this->units  = WEATHER_UNITS;
    }

    /**
     * Get weather data for a given city name.
     */
    public function getWeatherByCity(string $city): array
    {
        $city = trim($city);

        if ($city === '') {
            return [
                'success' => false,
                'error'   => 'Please type a city name!'
            ];
        }

        // If the user has not added a real API key yet, show friendly demo data
        // so the dashboard still works right away during testing.
        if ($this->apiKey === '' || $this->apiKey === 'YOUR_API_KEY_HERE') {
            return $this->getDemoWeather($city);
        }

        // Build the API web address (URL) with city, API key, and units
        $query = http_build_query([
            'q'     => $city,
            'appid' => $this->apiKey,
            'units' => $this->units
        ]);
        $url = $this->apiUrl . '?' . $query;

        // Ask PHP to fetch the data from the internet (timeout after 8 seconds)
        $context = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'timeout'       => 8,
                'ignore_errors' => true
            ]
        ]);

        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            return [
                'success' => false,
                'error'   => 'Could not connect to the weather service. Check your internet connection.'
            ];
        }

        $data = json_decode($response, true);

        if (!is_array($data)) {
            return [
                'success' => false,
                'error'   => 'Received invalid data from the weather service.'
            ];
        }

        // OpenWeatherMap sends 'cod' => 200 when everything is okay
        if (isset($data['cod']) && (int) $data['cod'] !== 200) {
            $message = $data['message'] ?? 'City not found.';
            if ((int) $data['cod'] === 401) {
                $message .= ' (Tip: Brand-new OpenWeatherMap API keys can take 15 minutes to 2 hours to activate. Also verify your key in .env.)';
            }
            return [
                'success' => false,
                'error'   => 'Oops! ' . ucfirst($message)
            ];
        }

        return [
            'success'     => true,
            'demo'        => false,
            'city'        => $data['name'] ?? $city,
            'country'     => $data['sys']['country'] ?? '',
            'temperature' => round($data['main']['temp'] ?? 0),
            'feels_like'  => round($data['main']['feels_like'] ?? 0),
            'humidity'    => $data['main']['humidity'] ?? 0,
            'wind_speed'  => $data['wind']['speed'] ?? 0,
            'condition'   => $data['weather'][0]['main'] ?? 'Clear',
            'description' => ucfirst($data['weather'][0]['description'] ?? 'Clear sky'),
            'icon_code'   => $data['weather'][0]['icon'] ?? '01d',
            'unit_symbol' => $this->units === 'imperial' ? '°F' : '°C',
            'wind_unit'   => $this->units === 'imperial' ? 'mph' : 'm/s'
        ];
    }

    /**
     * Sample weather data used ONLY when no API key is set in config.php.
     */
    private function getDemoWeather(string $city): array
    {
        $samples = [
            'london'   => ['country' => 'GB', 'temp' => 16, 'feels' => 15, 'hum' => 72, 'wind' => 4.2, 'cond' => 'Clouds', 'desc' => 'Partly cloudy', 'icon' => '02d'],
            'new york' => ['country' => 'US', 'temp' => 22, 'feels' => 21, 'hum' => 55, 'wind' => 3.5, 'cond' => 'Clear',  'desc' => 'Sunny sky',     'icon' => '01d'],
            'tokyo'    => ['country' => 'JP', 'temp' => 24, 'feels' => 25, 'hum' => 60, 'wind' => 2.8, 'cond' => 'Rain',   'desc' => 'Light rain',    'icon' => '10d'],
            'delhi'     => ['country' => 'IN', 'temp' => 31, 'feels' => 33, 'hum' => 45, 'wind' => 3.1, 'cond' => 'Clear',  'desc' => 'Bright sun',    'icon' => '01d'],
            'bangalore' => ['country' => 'IN', 'temp' => 26, 'feels' => 26, 'hum' => 58, 'wind' => 3.4, 'cond' => 'Clouds', 'desc' => 'Pleasant & breezy', 'icon' => '02d'],
            'bengaluru' => ['country' => 'IN', 'temp' => 26, 'feels' => 26, 'hum' => 58, 'wind' => 3.4, 'cond' => 'Clouds', 'desc' => 'Pleasant & breezy', 'icon' => '02d'],
            'paris'     => ['country' => 'FR', 'temp' => 19, 'feels' => 18, 'hum' => 64, 'wind' => 3.9, 'cond' => 'Clouds', 'desc' => 'Soft clouds',   'icon' => '03d']
        ];

        $key = strtolower($city);
        if (isset($samples[$key])) {
            $pick = $samples[$key];
        } else {
            // Simple predictable weather for any custom city typed in demo mode
            $pick = ['country' => 'DEMO', 'temp' => 25, 'feels' => 25, 'hum' => 50, 'wind' => 3.0, 'cond' => 'Clear', 'desc' => 'Nice weather (Demo)', 'icon' => '01d'];
        }

        $temp  = $pick['temp'];
        $feels = $pick['feels'];
        if ($this->units === 'imperial') {
            $temp  = round(($temp * 9 / 5) + 32);
            $feels = round(($feels * 9 / 5) + 32);
        }

        return [
            'success'     => true,
            'demo'        => true,
            'city'        => ucwords($city),
            'country'     => $pick['country'],
            'temperature' => $temp,
            'feels_like'  => $feels,
            'humidity'    => $pick['hum'],
            'wind_speed'  => $pick['wind'],
            'condition'   => $pick['cond'],
            'description' => $pick['desc'],
            'icon_code'   => $pick['icon'],
            'unit_symbol' => $this->units === 'imperial' ? '°F' : '°C',
            'wind_unit'   => $this->units === 'imperial' ? 'mph' : 'm/s'
        ];
    }
}

