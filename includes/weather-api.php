<?php
function getCoordinates($city) {
    $url = "https://nominatim.openstreetmap.org/search?format=json&q=" . urlencode($city) . "&limit=1";

    $context = stream_context_create([
        "http" => [
            "timeout" => 10,
            "user_agent" => "WeatherCast/1.0"
        ]
    ]);

    $response = file_get_contents($url, false, $context);

    if ($response !== false) {
        $data = json_decode($response, true);
        if (!empty($data) && isset($data[0]['lat'], $data[0]['lon'])) {
            return [
                'lat' => (float) $data[0]['lat'],
                'lon' => (float) $data[0]['lon']
            ];
        }
    }
    return null;
}

function getWeatherData($latitude, $longitude) {
    $url = "https://api.open-meteo.com/v1/forecast?latitude=$latitude&longitude=$longitude&current_weather=true&hourly=relative_humidity_2m&daily=weathercode,temperature_2m_max,temperature_2m_min";

    $context = stream_context_create([
        "http" => [
            "timeout" => 10,
            "ignore_errors" => true,
            "user_agent" => "WeatherCast/1.0"
        ]
    ]);

    $response = file_get_contents($url, false, $context);

    if ($response !== false) {
        $data = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $data;
        }
    }
    return null;
}

function getWeatherIcon($weathercode) {
    // WMO Weather interpretation codes
    $icons = [
        0 => 'fas fa-sun', // Clear sky
        1 => 'fas fa-cloud-sun', // Mainly clear
        2 => 'fas fa-cloud-sun', // Partly cloudy
        3 => 'fas fa-cloud', // Overcast
        45 => 'fas fa-smog', // Fog
        48 => 'fas fa-smog', // Depositing rime fog
        51 => 'fas fa-cloud-rain', // Drizzle: Light
        53 => 'fas fa-cloud-rain', // Drizzle: Moderate
        55 => 'fas fa-cloud-rain', // Drizzle: Dense
        56 => 'fas fa-cloud-rain', // Freezing Drizzle: Light
        57 => 'fas fa-cloud-rain', // Freezing Drizzle: Dense
        61 => 'fas fa-cloud-rain', // Rain: Slight
        63 => 'fas fa-cloud-rain', // Rain: Moderate
        65 => 'fas fa-cloud-showers-heavy', // Rain: Heavy
        66 => 'fas fa-cloud-rain', // Freezing Rain: Light
        67 => 'fas fa-cloud-showers-heavy', // Freezing Rain: Heavy
        71 => 'fas fa-snowflake', // Snow fall: Slight
        73 => 'fas fa-snowflake', // Snow fall: Moderate
        75 => 'fas fa-snowflake', // Snow fall: Heavy
        77 => 'fas fa-snowflake', // Snow grains
        80 => 'fas fa-cloud-rain', // Rain showers: Slight
        81 => 'fas fa-cloud-rain', // Rain showers: Moderate
        82 => 'fas fa-cloud-showers-heavy', // Rain showers: Violent
        85 => 'fas fa-snowflake', // Snow showers slight
        86 => 'fas fa-snowflake', // Snow showers heavy
        95 => 'fas fa-bolt', // Thunderstorm: Slight or moderate
        96 => 'fas fa-bolt', // Thunderstorm with slight hail
        99 => 'fas fa-bolt', // Thunderstorm with heavy hail
    ];

    return $icons[$weathercode] ?? 'fas fa-question';
}

function getWeatherDescription($weathercode) {
    $descriptions = [
        0 => 'Clear sky',
        1 => 'Mainly clear',
        2 => 'Partly cloudy',
        3 => 'Overcast',
        45 => 'Fog',
        48 => 'Depositing rime fog',
        51 => 'Light drizzle',
        53 => 'Moderate drizzle',
        55 => 'Dense drizzle',
        56 => 'Light freezing drizzle',
        57 => 'Dense freezing drizzle',
        61 => 'Slight rain',
        63 => 'Moderate rain',
        65 => 'Heavy rain',
        66 => 'Light freezing rain',
        67 => 'Heavy freezing rain',
        71 => 'Slight snow fall',
        73 => 'Moderate snow fall',
        75 => 'Heavy snow fall',
        77 => 'Snow grains',
        80 => 'Slight rain showers',
        81 => 'Moderate rain showers',
        82 => 'Violent rain showers',
        85 => 'Slight snow showers',
        86 => 'Heavy snow showers',
        95 => 'Thunderstorm',
        96 => 'Thunderstorm with hail',
        99 => 'Heavy thunderstorm with hail',
    ];

    return $descriptions[$weathercode] ?? 'Unknown';
}
?>
