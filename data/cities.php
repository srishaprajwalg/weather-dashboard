<?php
/**
 * data/cities.php
 * ---------------------------------------------------------
 * Local built-in city weather dataset (NO external API needed!).
 * Includes timezone and wind direction for live local clocks & compass.
 */

return [
    'bangalore' => [
        'city' => 'Bangalore', 'country' => 'IN', 'lat' => 12.9716, 'lon' => 77.5946,
        'timezone' => 'Asia/Kolkata', 'temp' => 26, 'humidity' => 58, 'wind' => 12, 'wind_deg' => 225,
        'condition' => 'Clouds', 'description' => 'Pleasant & partly cloudy', 'aqi' => 42, 'uv' => 6,
        'sunrise' => '06:24', 'sunset' => '18:02', 'pressure' => 1014
    ],
    'bengaluru' => [
        'city' => 'Bengaluru', 'country' => 'IN', 'lat' => 12.9716, 'lon' => 77.5946,
        'timezone' => 'Asia/Kolkata', 'temp' => 26, 'humidity' => 58, 'wind' => 12, 'wind_deg' => 225,
        'condition' => 'Clouds', 'description' => 'Pleasant & partly cloudy', 'aqi' => 42, 'uv' => 6,
        'sunrise' => '06:24', 'sunset' => '18:02', 'pressure' => 1014
    ],
    'delhi' => [
        'city' => 'Delhi', 'country' => 'IN', 'lat' => 28.6139, 'lon' => 77.2090,
        'timezone' => 'Asia/Kolkata', 'temp' => 31, 'humidity' => 38, 'wind' => 14, 'wind_deg' => 315,
        'condition' => 'Clear', 'description' => 'Bright & sunny', 'aqi' => 118, 'uv' => 8,
        'sunrise' => '06:48', 'sunset' => '17:36', 'pressure' => 1012
    ],
    'mumbai' => [
        'city' => 'Mumbai', 'country' => 'IN', 'lat' => 19.0760, 'lon' => 72.8777,
        'timezone' => 'Asia/Kolkata', 'temp' => 29, 'humidity' => 78, 'wind' => 18, 'wind_deg' => 270,
        'condition' => 'Rain', 'description' => 'Coastal showers', 'aqi' => 64, 'uv' => 5,
        'sunrise' => '06:55', 'sunset' => '18:08', 'pressure' => 1009
    ],
    'chennai' => [
        'city' => 'Chennai', 'country' => 'IN', 'lat' => 13.0827, 'lon' => 80.2707,
        'timezone' => 'Asia/Kolkata', 'temp' => 30, 'humidity' => 72, 'wind' => 16, 'wind_deg' => 135,
        'condition' => 'Clear', 'description' => 'Warm & breezy', 'aqi' => 52, 'uv' => 7,
        'sunrise' => '06:16', 'sunset' => '17:52', 'pressure' => 1011
    ],
    'kolkata' => [
        'city' => 'Kolkata', 'country' => 'IN', 'lat' => 22.5726, 'lon' => 88.3639,
        'timezone' => 'Asia/Kolkata', 'temp' => 27, 'humidity' => 66, 'wind' => 11, 'wind_deg' => 180,
        'condition' => 'Clouds', 'description' => 'Scattered clouds', 'aqi' => 86, 'uv' => 5,
        'sunrise' => '06:06', 'sunset' => '17:12', 'pressure' => 1013
    ],
    'hyderabad' => [
        'city' => 'Hyderabad', 'country' => 'IN', 'lat' => 17.3850, 'lon' => 78.4867,
        'timezone' => 'Asia/Kolkata', 'temp' => 28, 'humidity' => 48, 'wind' => 13, 'wind_deg' => 90,
        'condition' => 'Clear', 'description' => 'Clear blue sky', 'aqi' => 58, 'uv' => 7,
        'sunrise' => '06:28', 'sunset' => '17:50', 'pressure' => 1014
    ],
    'london' => [
        'city' => 'London', 'country' => 'GB', 'lat' => 51.5072, 'lon' => -0.1276,
        'timezone' => 'Europe/London', 'temp' => 11, 'humidity' => 81, 'wind' => 20, 'wind_deg' => 245,
        'condition' => 'Rain', 'description' => 'Light rain & drizzle', 'aqi' => 28, 'uv' => 2,
        'sunrise' => '07:58', 'sunset' => '15:52', 'pressure' => 1004
    ],
    'new york' => [
        'city' => 'New York', 'country' => 'US', 'lat' => 40.7128, 'lon' => -74.0060,
        'timezone' => 'America/New_York', 'temp' => 14, 'humidity' => 52, 'wind' => 19, 'wind_deg' => 295,
        'condition' => 'Clear', 'description' => 'Crisp & sunny', 'aqi' => 34, 'uv' => 4,
        'sunrise' => '07:12', 'sunset' => '16:31', 'pressure' => 1019
    ],
    'tokyo' => [
        'city' => 'Tokyo', 'country' => 'JP', 'lat' => 35.6762, 'lon' => 139.6503,
        'timezone' => 'Asia/Tokyo', 'temp' => 15, 'humidity' => 64, 'wind' => 15, 'wind_deg' => 45,
        'condition' => 'Rain', 'description' => 'Steady afternoon rain', 'aqi' => 31, 'uv' => 3,
        'sunrise' => '06:42', 'sunset' => '16:30', 'pressure' => 1008
    ],
    'paris' => [
        'city' => 'Paris', 'country' => 'FR', 'lat' => 48.8566, 'lon' => 2.3522,
        'timezone' => 'Europe/Paris', 'temp' => 12, 'humidity' => 70, 'wind' => 14, 'wind_deg' => 210,
        'condition' => 'Clouds', 'description' => 'Soft overcast clouds', 'aqi' => 39, 'uv' => 2,
        'sunrise' => '08:32', 'sunset' => '16:54', 'pressure' => 1015
    ],
    'singapore' => [
        'city' => 'Singapore', 'country' => 'SG', 'lat' => 1.3521, 'lon' => 103.8198,
        'timezone' => 'Asia/Singapore', 'temp' => 29, 'humidity' => 84, 'wind' => 17, 'wind_deg' => 160,
        'condition' => 'Thunderstorm', 'description' => 'Tropical thunderstorm', 'aqi' => 36, 'uv' => 6,
        'sunrise' => '06:54', 'sunset' => '18:58', 'pressure' => 1006
    ],
    'reykjavik' => [
        'city' => 'Reykjavik', 'country' => 'IS', 'lat' => 64.1466, 'lon' => -21.9426,
        'timezone' => 'Atlantic/Reykjavik', 'temp' => -2, 'humidity' => 79, 'wind' => 26, 'wind_deg' => 20,
        'condition' => 'Snow', 'description' => 'Light snowfall', 'aqi' => 14, 'uv' => 1,
        'sunrise' => '11:02', 'sunset' => '15:35', 'pressure' => 998
    ],
    'dubai' => [
        'city' => 'Dubai', 'country' => 'AE', 'lat' => 25.2048, 'lon' => 55.2708,
        'timezone' => 'Asia/Dubai', 'temp' => 34, 'humidity' => 34, 'wind' => 16, 'wind_deg' => 330,
        'condition' => 'Clear', 'description' => 'Hot & clear sky', 'aqi' => 68, 'uv' => 9,
        'sunrise' => '06:52', 'sunset' => '17:31', 'pressure' => 1015
    ],
    'sydney' => [
        'city' => 'Sydney', 'country' => 'AU', 'lat' => -33.8688, 'lon' => 151.2093,
        'timezone' => 'Australia/Sydney', 'temp' => 25, 'humidity' => 56, 'wind' => 21, 'wind_deg' => 110,
        'condition' => 'Clear', 'description' => 'Sunny harbor breeze', 'aqi' => 22, 'uv' => 8,
        'sunrise' => '05:38', 'sunset' => '19:56', 'pressure' => 1017
    ],
    'shimla' => [
        'city' => 'Shimla', 'country' => 'IN', 'lat' => 31.1048, 'lon' => 77.1734,
        'timezone' => 'Asia/Kolkata', 'temp' => 3, 'humidity' => 74, 'wind' => 15, 'wind_deg' => 350,
        'condition' => 'Snow', 'description' => 'Fresh mountain snow', 'aqi' => 19, 'uv' => 4,
        'sunrise' => '07:08', 'sunset' => '17:22', 'pressure' => 1018
    ],
];
