<?php
/**
 * models/WeatherModel.php
 * ---------------------------------------------------------
 * MODEL (Data Layer - 100% Pure PHP, No External API Needed):
 * Generates realistic current weather, 24-hour timeline,
 * 7-day prediction, alerts, local timezone clock, wind compass,
 * and supports saving custom cities to data/custom_cities.json.
 */

class WeatherModel
{
    private array $cities;
    private string $customFile;
    private string $units;

    public function __construct()
    {
        $this->customFile = __DIR__ . '/../data/custom_cities.json';
        $this->units      = defined('WEATHER_UNITS') ? WEATHER_UNITS : 'metric';
        $this->loadAllCities();
    }

    private function loadAllCities(): void
    {
        $base = require __DIR__ . '/../data/cities.php';

        if (file_exists($this->customFile)) {
            $json = @file_get_contents($this->customFile);
            $custom = json_decode((string) $json, true);
            if (is_array($custom)) {
                $base = array_merge($base, $custom);
            }
        }

        $this->cities = $base;
    }

    /**
     * Save a new city submitted from the "Add City" modal into custom_cities.json.
     */
    public function saveCustomCity(array $input): array
    {
        $cityName = trim((string) ($input['city'] ?? ''));
        if ($cityName === '') {
            return ['success' => false, 'error' => 'City name is required.'];
        }
        if (!preg_match('/^[\p{L}\p{M}\p{N} .\'-]{1,50}$/u', $cityName)) {
            return ['success' => false, 'error' => 'Invalid city name. Use 1-50 letters, numbers, spaces, or . \' - only.'];
        }

        $country = strtoupper(substr(trim((string) ($input['country'] ?? 'IN')), 0, 4)) ?: 'IN';
        $temp    = (int) ($input['temp'] ?? 25);
        $hum     = max(10, min(100, (int) ($input['humidity'] ?? 60)));
        $wind    = max(1, min(120, (int) ($input['wind'] ?? 12)));
        $cond    = trim((string) ($input['condition'] ?? 'Clear'));
        $allowed = ['Clear', 'Clouds', 'Rain', 'Thunderstorm', 'Snow'];
        if (!in_array($cond, $allowed, true)) {
            $cond = 'Clear';
        }

        $lat = is_numeric($input['lat'] ?? null) ? (float) $input['lat'] : 20.0;
        $lon = is_numeric($input['lon'] ?? null) ? (float) $input['lon'] : 78.0;

        $desc = trim((string) ($input['description'] ?? ''));
        if ($desc === '') {
            $desc = match ($cond) {
                'Rain'         => 'Light rain showers',
                'Thunderstorm' => 'Thunderstorm activity',
                'Snow'         => 'Snowfall',
                'Clouds'       => 'Partly cloudy',
                default        => 'Clear & sunny',
            };
        }

        $entry = [
            'city'        => ucwords($cityName),
            'country'     => $country,
            'lat'         => round($lat, 4),
            'lon'         => round($lon, 4),
            'timezone'    => 'UTC',
            'temp'        => $temp,
            'humidity'    => $hum,
            'wind'        => $wind,
            'wind_deg'    => rand(0, 359),
            'condition'   => $cond,
            'description' => $desc,
            'aqi'         => (int) ($input['aqi'] ?? 45),
            'uv'          => (int) ($input['uv'] ?? 5),
            'sunrise'     => '06:20',
            'sunset'      => '18:10',
            'pressure'    => 1013,
        ];

        $existing = [];
        if (file_exists($this->customFile)) {
            $decoded = json_decode((string) @file_get_contents($this->customFile), true);
            if (is_array($decoded)) {
                $existing = $decoded;
            }
        }

        $key = strtolower($cityName);
        $existing[$key] = $entry;
        @file_put_contents($this->customFile, json_encode($existing, JSON_PRETTY_PRINT));

        $this->loadAllCities();
        return $this->getWeatherByCity($cityName);
    }

    /**
     * Return all preset & custom cities for map pins and autocomplete.
     */
    public function getMapCities(): array
    {
        $pins = [];
        $seen = [];

        foreach ($this->cities as $info) {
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

    public function getWeatherByCity(string $city): array
    {
        $city = trim($city);
        if ($city === '') {
            return ['success' => false, 'error' => 'Please enter a city name!'];
        }

        $key = strtolower($city);
        $base = $this->cities[$key] ?? $this->generateCustomCityData($city);

        return $this->buildDashboardPayload($base);
    }

    public function getWeatherByCoords(float $lat, float $lon, string $label = ''): array
    {
        foreach ($this->cities as $info) {
            if (hypot($info['lat'] - $lat, $info['lon'] - $lon) < 0.7) {
                return $this->buildDashboardPayload($info);
            }
        }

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
            'timezone'    => 'UTC',
            'temp'        => $baseTempC,
            'humidity'    => 45 + ($seed % 40),
            'wind'        => 8 + ($seed % 18),
            'wind_deg'    => ($seed * 17) % 360,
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
            'timezone'    => 'UTC',
            'temp'        => $temp,
            'humidity'    => 42 + ($hash % 45),
            'wind'        => 7 + ($hash % 19),
            'wind_deg'    => $hash % 360,
            'condition'   => $pick[0],
            'description' => $pick[1],
            'aqi'         => 25 + ($hash % 75),
            'uv'          => 2 + ($hash % 7),
            'sunrise'     => '06:18',
            'sunset'      => '18:10',
            'pressure'    => 1006 + ($hash % 16),
        ];
    }

    private function buildDashboardPayload(array $base): array
    {
        $tempC     = (int) $base['temp'];
        $feelsLike = $tempC + ($base['humidity'] > 70 ? 2 : ($base['wind'] > 20 ? -2 : 0));
        $windDeg   = (int) ($base['wind_deg'] ?? 210);
        $timeInfo  = $this->computeLocalTime($base['timezone'] ?? 'UTC', (float) $base['lon'], $base['sunrise'], $base['sunset']);

        $hourly = $this->buildHourlyTimeline($tempC, $base['condition'], $base['humidity'], $base['wind'], $timeInfo['hour24']);
        $daily  = $this->buildSevenDayPrediction($tempC, $base['condition'], $base['city']);
        $hourlyTemps = array_column($hourly, 'temp_c');
        if (!empty($hourlyTemps) && isset($daily[0])) {
            $daily[0]['high_c'] = max($hourlyTemps);
            $daily[0]['low_c']  = min($hourlyTemps);
        }
        $alerts = $this->buildAlerts($tempC, $base['condition'], (int) $base['aqi'], (int) $base['uv'], (int) $base['wind']);

        return [
            'success'      => true,
            'source'       => 'local-engine',
            'city'         => $base['city'],
            'country'      => $base['country'],
            'lat'          => $base['lat'],
            'lon'          => $base['lon'],
            'local_time'    => $timeInfo['formatted'],
            'local_minutes' => $timeInfo['minutes'],
            'is_night'      => $timeInfo['is_night'],
            'temp_c'       => $tempC,
            'feels_like_c' => $feelsLike,
            'humidity'     => $base['humidity'],
            'wind_kmh'     => $base['wind'],
            'wind_deg'     => $windDeg,
            'wind_dir'     => $this->degToCompass($windDeg),
            'pressure'     => $base['pressure'],
            'aqi'          => $base['aqi'],
            'aqi_label'    => $this->getAqiLabel((int) $base['aqi']),
            'uv'           => $base['uv'],
            'uv_label'     => $this->getUvLabel((int) $base['uv']),
            'sunrise'      => $base['sunrise'],
            'sunset'       => $base['sunset'],
            'condition'    => $base['condition'],
            'description'  => $base['description'],
            'alerts'       => $alerts,
            'advice'       => $this->getComfortAdvice($tempC, $base['condition'], (int) $base['uv'], (int) $base['aqi']),
            'hourly'       => $hourly,
            'daily'        => $daily,
            'default_unit' => $this->units === 'imperial' ? 'F' : 'C',
        ];
    }

    private function computeLocalTime(string $tzName, float $lon, string $sunrise, string $sunset): array
    {
        try {
            if ($tzName !== 'UTC') {
                $dt = new DateTimeImmutable('now', new DateTimeZone($tzName));
            } else {
                // Approximate solar offset from longitude when timezone is generic
                $offsetHours = (int) round($lon / 15);
                $sign = $offsetHours >= 0 ? '+' : '-';
                $dt = new DateTimeImmutable('now', new DateTimeZone('UTC'));
                $dt = $dt->modify($sign . abs($offsetHours) . ' hours');
            }
        } catch (Throwable) {
            $dt = new DateTimeImmutable('now');
        }

        $hm = $dt->format('H:i');
        $isNight = ($hm < $sunrise || $hm >= $sunset);

        return [
            'formatted' => $dt->format('D, h:i A'),
            'hour24'    => (int) $dt->format('G'),
            'minutes'   => ((int) $dt->format('G') * 60) + (int) $dt->format('i'),
            'is_night'  => $isNight,
        ];
    }

    private function degToCompass(int $deg): string
    {
        $dirs = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
        return $dirs[(int) round(($deg % 360) / 45) % 8];
    }

    private function buildAlerts(int $tempC, string $condition, int $aqi, int $uv, int $wind): array
    {
        $alerts = [];

        if ($condition === 'Thunderstorm') {
            $alerts[] = ['level' => 'danger', 'icon' => '⛈️', 'title' => 'Thunderstorm Warning', 'text' => 'Heavy rain & lightning expected. Stay indoors.'];
        } elseif ($condition === 'Snow' || $tempC <= 0) {
            $alerts[] = ['level' => 'info', 'icon' => '❄️', 'title' => 'Cold & Snow Advisory', 'text' => 'Sub-zero or snowy conditions — dress warmly and watch for slippery roads.'];
        }

        if ($tempC >= 33) {
            $alerts[] = ['level' => 'warning', 'icon' => '🌡️', 'title' => 'Heat Advisory', 'text' => 'High daytime temperatures. Drink plenty of water.'];
        }
        if ($aqi > 100) {
            $alerts[] = ['level' => 'warning', 'icon' => '😷', 'title' => 'Air Quality Alert', 'text' => "AQI is {$aqi} (Elevated). Sensitive groups should limit outdoor exertion."];
        }
        if ($uv >= 8) {
            $alerts[] = ['level' => 'warning', 'icon' => '☀️', 'title' => 'Very High UV Alert', 'text' => 'Use SPF 30+ sunscreen and sunglasses between 10 AM and 4 PM.'];
        }
        if ($wind >= 25) {
            $alerts[] = ['level' => 'info', 'icon' => '💨', 'title' => 'Strong Wind Notice', 'text' => "Gusty winds around {$wind} km/h."];
        }

        return $alerts;
    }

    private function buildHourlyTimeline(int $baseTempC, string $condition, int $humidity, int $wind, int $startHour): array
    {
        $timeline = [];
        $baseRainChance = match ($condition) {
            'Thunderstorm' => 82,
            'Rain'         => 68,
            'Snow'         => 60,
            'Clouds'       => 24,
            default        => 8,
        };

        $startWave = sin((($startHour - 8) / 24) * 2 * M_PI);

        for ($i = 0; $i < 24; $i++) {
            $hour = ($startHour + $i) % 24;
            $wave = sin((($hour - 8) / 24) * 2 * M_PI);
            $delta = $wave - $startWave;
            $tempC = (int) round($baseTempC + ($delta * 2.5));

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
                'humidity'    => max(25, min(98, $humidity - (int) round($delta * 8))),
                'wind_kmh'    => max(3, $wind + (($i + 2) % 5) - 2),
                'condition'   => $hourCondition,
            ];
        }

        return $timeline;
    }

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
                $idx = ($seed + $d * 3) % 5;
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
