<?php
/**
 * models/WeatherModel.php
 * ---------------------------------------------------------
 * MODEL (Data Layer - 100% Pure PHP, No External API Needed):
 * Generates realistic current weather, 24-hour timeline,
 * 7-day prediction, map coordinates, and comfort advice
 * using local city data and mathematical weather curves.
 */

class WeatherModel
{
    private array $cities;
    private string $units;

    public function __construct()
    {
        $this->cities = require __DIR__ . '/../data/cities.php';
        $this->units  = defined('WEATHER_UNITS') ? WEATHER_UNITS : 'metric';
    }

    /**
     * Return all preset cities so the map can display interactive pins.
     */
    public function getMapCities(): array
    {
        $pins = [];
        $seen = [];

        foreach ($this->cities as $key => $info) {
            // Avoid duplicate Bangalore/Bengaluru pin at exact same coords
            $coordKey = $info['lat'] . ',' . $info['lon'];
            if (isset($seen[$coordKey])) {
                continue;
            }
            $seen[$coordKey] = true;

            $pins[] = [
                'city'      => $info['city'],
                'country'   => $info['country'],
                'lat'       => $info['lat'],
                'lon'       => $info['lon'],
                'temp_c'    => $info['temp'],
                'condition' => $info['condition'],
            ];
        }

        return $pins;
    }

    /**
     * Get full weather dashboard payload for a city name.
     */
    public function getWeatherByCity(string $city): array
    {
        $city = trim($city);

        if ($city === '') {
            return [
                'success' => false,
                'error'   => 'Please enter a city name!'
            ];
        }

        $key = strtolower($city);
        $base = $this->cities[$key] ?? $this->generateCustomCityData($city);

        return $this->buildDashboardPayload($base);
    }

    /**
     * Get weather when a user clicks anywhere on the interactive map.
     */
    public function getWeatherByCoords(float $lat, float $lon, string $label = ''): array
    {
        // Check if clicked near one of our known cities
        foreach ($this->cities as $info) {
            $dist = hypot($info['lat'] - $lat, $info['lon'] - $lon);
            if ($dist < 0.7) {
                return $this->buildDashboardPayload($info);
            }
        }

        // Otherwise compute realistic climate weather based on latitude
        $absLat = abs($lat);
        $baseTempC = (int) round(31 - ($absLat * 0.48));
        $seed = abs((int) round(($lat * 100) + ($lon * 100)));

        $conditions = ['Clear', 'Clouds', 'Rain'];
        if ($baseTempC <= 2) {
            $condition = 'Snow';
            $desc = 'Cold & snowy';
        } elseif ($absLat < 15 && ($seed % 5 === 0)) {
            $condition = 'Thunderstorm';
            $desc = 'Tropical thunderstorm';
        } else {
            $condition = $conditions[$seed % count($conditions)];
            $desc = match ($condition) {
                'Clear'  => 'Clear sky',
                'Rain'   => 'Passing showers',
                default  => 'Partly cloudy',
            };
        }

        $cityName = $label !== '' ? $label : sprintf('Location (%.2f°, %.2f°)', $lat, $lon);

        $base = [
            'city'        => $cityName,
            'country'     => 'MAP',
            'lat'         => round($lat, 4),
            'lon'         => round($lon, 4),
            'temp'        => $baseTempC,
            'humidity'    => 45 + ($seed % 40),
            'wind'        => 8 + ($seed % 18),
            'condition'   => $condition,
            'description' => $desc,
            'aqi'         => 22 + ($seed % 65),
            'uv'          => max(1, min(10, (int) round(9 - ($absLat / 10)))),
            'sunrise'     => '06:20',
            'sunset'      => '18:05',
            'pressure'    => 1005 + ($seed % 18),
        ];

        return $this->buildDashboardPayload($base);
    }

    /**
     * Deterministic weather generator for any custom city name typed by the user.
     */
    private function generateCustomCityData(string $city): array
    {
        $hash = crc32(strtolower($city));
        $lat  = round((($hash % 110) - 50) * 0.85, 4);
        $lon  = round(((($hash >> 4) % 300) - 150) * 0.9, 4);

        $conditions = [
            ['Clear', 'Sunny & clear'],
            ['Clouds', 'Partly cloudy'],
            ['Rain', 'Light rain showers'],
            ['Thunderstorm', 'Evening thunderstorms'],
            ['Snow', 'Chilly & snowy'],
        ];

        $pick = $conditions[$hash % count($conditions)];
        $temp = $pick[0] === 'Snow' ? (-1 + ($hash % 4)) : (15 + ($hash % 18));

        return [
            'city'        => ucwords($city),
            'country'     => 'LOCAL',
            'lat'         => $lat,
            'lon'         => $lon,
            'temp'        => $temp,
            'humidity'    => 42 + ($hash % 45),
            'wind'        => 7 + ($hash % 19),
            'condition'   => $pick[0],
            'description' => $pick[1],
            'aqi'         => 25 + ($hash % 75),
            'uv'          => 2 + ($hash % 7),
            'sunrise'     => '06:18',
            'sunset'      => '18:10',
            'pressure'    => 1006 + ($hash % 16),
        ];
    }

    /**
     * Build the complete structured array with current, hourly timeline,
     * 7-day prediction, and smart advice.
     */
    private function buildDashboardPayload(array $base): array
    {
        $tempC     = (int) $base['temp'];
        $feelsLike = $tempC + ($base['humidity'] > 70 ? 2 : ($base['wind'] > 20 ? -2 : 0));
        $hourly    = $this->buildHourlyTimeline($tempC, $base['condition'], $base['humidity'], $base['wind']);
        $daily     = $this->buildSevenDayPrediction($tempC, $base['condition'], $base['city']);

        return [
            'success'      => true,
            'source'       => 'local-engine',
            'city'         => $base['city'],
            'country'      => $base['country'],
            'lat'          => $base['lat'],
            'lon'          => $base['lon'],
            'temp_c'       => $tempC,
            'feels_like_c' => $feelsLike,
            'humidity'     => $base['humidity'],
            'wind_kmh'     => $base['wind'],
            'pressure'     => $base['pressure'],
            'aqi'          => $base['aqi'],
            'aqi_label'    => $this->getAqiLabel((int) $base['aqi']),
            'uv'           => $base['uv'],
            'uv_label'     => $this->getUvLabel((int) $base['uv']),
            'sunrise'      => $base['sunrise'],
            'sunset'       => $base['sunset'],
            'condition'    => $base['condition'],
            'description'  => $base['description'],
            'advice'       => $this->getComfortAdvice($tempC, $base['condition'], (int) $base['uv'], (int) $base['aqi']),
            'hourly'       => $hourly,
            'daily'        => $daily,
            'default_unit' => $this->units === 'imperial' ? 'F' : 'C',
        ];
    }

    /**
     * Create a 24-hour timeline using a smooth diurnal temperature sine wave.
     */
    private function buildHourlyTimeline(int $baseTempC, string $condition, int $humidity, int $wind): array
    {
        $currentHour = (int) date('G');
        $timeline = [];

        $baseRainChance = match ($condition) {
            'Thunderstorm' => 82,
            'Rain'         => 68,
            'Snow'         => 60,
            'Clouds'       => 24,
            default        => 8,
        };

        for ($i = 0; $i < 24; $i++) {
            $hour = ($currentHour + $i) % 24;
            // Warmest around 14:00 (2 PM), coolest around 04:00 (4 AM)
            $wave = sin((($hour - 8) / 24) * 2 * M_PI);
            $tempC = (int) round($baseTempC + ($wave * 4.5));

            $rainWave = (int) round(sin(($i / 5) + 0.5) * 14);
            $rainChance = max(0, min(100, $baseRainChance + $rainWave));

            $hourCondition = $condition;
            if ($condition === 'Rain' && $rainChance < 40) {
                $hourCondition = 'Clouds';
            } elseif ($condition === 'Clear' && ($hour >= 20 || $hour <= 5)) {
                $hourCondition = 'Clear Night';
            }

            $timeline[] = [
                'label'       => $i === 0 ? 'Now' : sprintf('%02d:00', $hour),
                'hour'        => $hour,
                'temp_c'      => $tempC,
                'rain_chance' => $rainChance,
                'humidity'    => max(25, min(98, $humidity - (int) round($wave * 8))),
                'wind_kmh'    => max(3, $wind + ($i % 5) - 2),
                'condition'   => $hourCondition,
            ];
        }

        return $timeline;
    }

    /**
     * Create a 7-day weather prediction using deterministic daily trends.
     */
    private function buildSevenDayPrediction(int $baseTempC, string $condition, string $city): array
    {
        $seed = crc32($city);
        $cycle = ['Clear', 'Clouds', 'Rain', 'Clouds', 'Clear', 'Thunderstorm', 'Snow'];
        $days = [];

        for ($d = 0; $d < 7; $d++) {
            $timestamp = strtotime("+{$d} day");
            $dayLabel = $d === 0 ? 'Today' : ($d === 1 ? 'Tomorrow' : date('D', $timestamp));
            $dateLabel = date('M j', $timestamp);

            if ($d === 0) {
                $dayCond = $condition;
            } elseif ($condition === 'Snow') {
                $dayCond = ($d % 2 === 0) ? 'Snow' : 'Clouds';
            } else {
                $idx = ($seed + $d * 3) % 5; // Clear, Clouds, Rain, Clouds, Clear
                $dayCond = $cycle[$idx];
            }

            $offset = (int) round(sin(($d + ($seed % 4)) * 0.9) * 3);
            $highC  = $baseTempC + 2 + $offset;
            $lowC   = $baseTempC - 6 + $offset;

            $rainChance = match ($dayCond) {
                'Thunderstorm' => 85,
                'Rain'         => 70,
                'Snow'         => 65,
                'Clouds'       => 25,
                default        => 10,
            };

            $days[] = [
                'day'         => $dayLabel,
                'date'        => $dateLabel,
                'condition'   => $dayCond,
                'high_c'      => $highC,
                'low_c'       => $lowC,
                'rain_chance' => $rainChance,
                'wind_kmh'    => 10 + (($seed + $d * 5) % 14),
            ];
        }

        return $days;
    }

    private function getAqiLabel(int $aqi): string
    {
        if ($aqi <= 50) return 'Good';
        if ($aqi <= 100) return 'Moderate';
        return 'Unhealthy';
    }

    private function getUvLabel(int $uv): string
    {
        if ($uv <= 2) return 'Low';
        if ($uv <= 5) return 'Moderate';
        if ($uv <= 7) return 'High';
        return 'Very High';
    }

    private function getComfortAdvice(int $tempC, string $condition, int $uv, int $aqi): array
    {
        $tips = [];

        if (in_array($condition, ['Rain', 'Thunderstorm'], true)) {
            $tips[] = '☔ Carry an umbrella — rain is expected.';
        } elseif ($condition === 'Snow') {
            $tips[] = '🧥 Bundle up in a warm winter coat & gloves.';
        } elseif ($tempC >= 30) {
            $tips[] = '💧 Stay hydrated and wear light cotton clothes.';
        } elseif ($tempC <= 12) {
            $tips[] = '🧣 A light jacket or sweater is recommended.';
        } else {
            $tips[] = '🚶 Great weather for outdoor walks and activities!';
        }

        if ($uv >= 6) {
            $tips[] = '🕶️ High UV index — use sunscreen if heading out.';
        }
        if ($aqi > 100) {
            $tips[] = '😷 Air quality is elevated — limit heavy outdoor exercise.';
        }

        return $tips;
    }
}
