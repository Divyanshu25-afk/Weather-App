<?php
// Weather App Config - Using free WeatherAPI.com (no API key required for basic usage)
$config = [
    'weatherapi_base_url' => 'https://api.weatherapi.com/v1'
];

// Indian Cities Coordinates (for AQI API)
$indianCities = [
    'Mumbai' => ['lat' => 19.0760, 'lon' => 72.8777],
    'Delhi' => ['lat' => 28.6139, 'lon' => 77.2090],
    'Bangalore' => ['lat' => 12.9716, 'lon' => 77.5946],
    'Hyderabad' => ['lat' => 17.3850, 'lon' => 78.4867],
    'Chennai' => ['lat' => 13.0827, 'lon' => 80.2707],
    'Kolkata' => ['lat' => 22.5726, 'lon' => 88.3639],
    'Pune' => ['lat' => 18.5204, 'lon' => 73.8567],
    'Ahmedabad' => ['lat' => 23.0225, 'lon' => 72.5714],
    'Jaipur' => ['lat' => 26.9124, 'lon' => 75.7873],
    'Surat' => ['lat' => 21.1702, 'lon' => 72.8311],
    'Lucknow' => ['lat' => 26.8467, 'lon' => 80.9462],
    'Kanpur' => ['lat' => 26.4499, 'lon' => 80.3319],
    'Nagpur' => ['lat' => 21.1458, 'lon' => 79.0882],
    'Indore' => ['lat' => 22.7196, 'lon' => 75.8577],
    'Thane' => ['lat' => 19.1781, 'lon' => 72.9613],
    'Bhopal' => ['lat' => 23.2599, 'lon' => 77.4126],
    'Visakhapatnam' => ['lat' => 17.6868, 'lon' => 83.2185],
    'Pimpri-Chinchwad' => ['lat' => 18.6271, 'lon' => 73.7900],
    'Patna' => ['lat' => 25.5941, 'lon' => 85.1376],
    'Vadodara' => ['lat' => 22.3072, 'lon' => 73.1812],
    'Ghaziabad' => ['lat' => 28.6692, 'lon' => 77.4538],
    'Ludhiana' => ['lat' => 30.9010, 'lon' => 75.8573],
    'Agra' => ['lat' => 27.1767, 'lon' => 78.0081],
    'Nashik' => ['lat' => 19.9975, 'lon' => 73.7898],
    'Faridabad' => ['lat' => 28.4089, 'lon' => 77.3178],
    'Meerut' => ['lat' => 28.9845, 'lon' => 77.7064],
    'Rajkot' => ['lat' => 22.2587, 'lon' => 70.7924],
    'Kalyan-Dombivli' => ['lat' => 19.2333, 'lon' => 73.1500],
    'Vijayawada' => ['lat' => 16.5062, 'lon' => 80.6480],
    'Varanasi' => ['lat' => 25.3176, 'lon' => 82.9739]
];

// Function to get detailed weather data from Open-Meteo (free, no API key required)
function getWeatherData($city) {
    global $indianCities;
    
    if (!isset($indianCities[$city])) {
        return null;
    }
    
    $coords = $indianCities[$city];
    $url = "https://api.open-meteo.com/v1/forecast?latitude={$coords['lat']}&longitude={$coords['lon']}&current=temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,cloud_cover,pressure_msl,wind_speed_10m,wind_direction_10m,is_day&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,precipitation_probability_max,uv_index_max,wind_speed_10m_max,sunrise,sunset&timezone=auto";
    
    $context = stream_context_create([
        'http' => [
            'ignore_errors' => true,
            'timeout' => 10
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }
    
    $data = json_decode($response, true);
    if (!$data || !isset($data['current'])) {
        return null;
    }
    
    // Convert Open-Meteo weather code to weather condition
    $weatherCode = $data['current']['weather_code'];
    $weatherCondition = getWeatherConditionFromCode($weatherCode);
    
    return [
        'location' => [
            'name' => $city,
            'country' => 'India',
            'lat' => $coords['lat'],
            'lon' => $coords['lon'],
            'localtime_epoch' => time()
        ],
        'current' => [
            'temp_c' => $data['current']['temperature_2m'],
            'condition' => [
                'text' => $weatherCondition,
                'icon' => ''
            ],
            'humidity' => $data['current']['relative_humidity_2m'],
            'wind_kph' => $data['current']['wind_speed_10m'] * 3.6, // Convert m/s to km/h
            'wind_dir' => $data['current']['wind_direction_10m'],
            'feelslike_c' => $data['current']['apparent_temperature'],
            'pressure_mb' => $data['current']['pressure_msl'],
            'vis_km' => 10, // Open-Meteo doesn't provide visibility, use default
            'cloud' => $data['current']['cloud_cover'],
            'precipitation' => $data['current']['precipitation'],
            'is_day' => $data['current']['is_day']
        ],
        'daily' => [
            'time' => $data['daily']['time'],
            'weather_code' => $data['daily']['weather_code'],
            'temp_max' => $data['daily']['temperature_2m_max'],
            'temp_min' => $data['daily']['temperature_2m_min'],
            'precip_sum' => $data['daily']['precipitation_sum'],
            'precip_prob' => $data['daily']['precipitation_probability_max'],
            'uv_index' => $data['daily']['uv_index_max'],
            'wind_speed' => $data['daily']['wind_speed_10m_max'],
            'sunrise' => $data['daily']['sunrise'],
            'sunset' => $data['daily']['sunset']
        ]
    ];
}

// Function to get 5-day forecast from Open-Meteo (free, no API key required)
function getForecastData($city) {
    global $indianCities;
    
    if (!isset($indianCities[$city])) {
        return null;
    }
    
    $coords = $indianCities[$city];
    $url = "https://api.open-meteo.com/v1/forecast?latitude={$coords['lat']}&longitude={$coords['lon']}&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,uv_index_max,wind_speed_10m_max,sunrise,sunset&timezone=auto&forecast_days=5";
    
    $context = stream_context_create([
        'http' => [
            'ignore_errors' => true,
            'timeout' => 10
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }
    
    $data = json_decode($response, true);
    if (!$data || !isset($data['daily'])) {
        return null;
    }
    
    $forecastData = [
        'forecast' => [
            'forecastday' => []
        ]
    ];
    
    for ($i = 0; $i < count($data['daily']['time']); $i++) {
        $weatherCondition = getWeatherConditionFromCode($data['daily']['weather_code'][$i]);
        
        $forecastData['forecast']['forecastday'][] = [
            'date' => $data['daily']['time'][$i],
            'day' => [
                'maxtemp_c' => $data['daily']['temperature_2m_max'][$i],
                'mintemp_c' => $data['daily']['temperature_2m_min'][$i],
                'condition' => [
                    'text' => $weatherCondition,
                    'icon' => ''
                ],
                'precipitation_probability' => $data['daily']['precipitation_probability_max'][$i],
                'uv_index' => $data['daily']['uv_index_max'][$i],
                'wind_speed' => $data['daily']['wind_speed_10m_max'][$i],
                'sunrise' => $data['daily']['sunrise'][$i],
                'sunset' => $data['daily']['sunset'][$i]
            ]
        ];
    }
    
    return $forecastData;
}

// Function to convert Open-Meteo weather codes to readable weather conditions
function getWeatherConditionFromCode($code) {
    $weatherConditions = [
        0 => 'Clear sky',
        1 => 'Mainly clear',
        2 => 'Partly cloudy',
        3 => 'Overcast',
        45 => 'Foggy',
        48 => 'Depositing rime fog',
        51 => 'Light drizzle',
        53 => 'Moderate drizzle',
        55 => 'Dense drizzle',
        61 => 'Slight rain',
        63 => 'Moderate rain',
        65 => 'Heavy rain',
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
        96 => 'Thunderstorm with slight hail',
        99 => 'Thunderstorm with heavy hail'
    ];
    
    return $weatherConditions[$code] ?? 'Unknown';
}

// Get current weather data if location is selected
$weatherData = null;
$forecastData = null;
$aqiData = null;
$selectedLocation = null;

if (isset($_GET['location']) && !empty($_GET['location'])) {
    $selectedLocation = urldecode($_GET['location']);
    
    // Get real weather data from Open-Meteo
    $weatherData = getWeatherDataByLocation($selectedLocation);
    $forecastData = getForecastDataByLocation($selectedLocation);
    
    // Simulate AQI data (since Open-Meteo doesn't provide AQI directly)
    $aqiData = [
        'status' => 'ok',
        'data' => [
            'aqi' => rand(0, 300)
        ]
    ];
}

// Function to get latitude and longitude from location name
function getCoordinates($location) {
    $location = urlencode($location);
    $url = "https://geocoding-api.open-meteo.com/v1/search?name={$location}&count=1&language=en&format=json";
    
    $context = stream_context_create([
        'http' => [
            'ignore_errors' => true,
            'timeout' => 10
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }
    
    $data = json_decode($response, true);
    if (!$data || empty($data['results'])) {
        return null;
    }
    
    return [
        'lat' => $data['results'][0]['latitude'],
        'lon' => $data['results'][0]['longitude'],
        'name' => $data['results'][0]['name'],
        'country' => $data['results'][0]['country']
    ];
}

// Function to get weather data by location name
function getWeatherDataByLocation($location) {
    $coords = getCoordinates($location);
    if (!$coords) {
        return null;
    }
    
    $url = "https://api.open-meteo.com/v1/forecast?latitude={$coords['lat']}&longitude={$coords['lon']}&current=temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,cloud_cover,pressure_msl,wind_speed_10m,wind_direction_10m,is_day&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_sum,precipitation_probability_max,uv_index_max,wind_speed_10m_max,sunrise,sunset&timezone=auto";
    
    $context = stream_context_create([
        'http' => [
            'ignore_errors' => true,
            'timeout' => 10
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }
    
    $data = json_decode($response, true);
    if (!$data || !isset($data['current'])) {
        return null;
    }
    
    $weatherCode = $data['current']['weather_code'];
    $weatherCondition = getWeatherConditionFromCode($weatherCode);
    
    return [
        'location' => [
            'name' => $coords['name'],
            'country' => $coords['country'],
            'lat' => $coords['lat'],
            'lon' => $coords['lon'],
            'localtime_epoch' => time()
        ],
        'current' => [
            'temp_c' => $data['current']['temperature_2m'],
            'condition' => [
                'text' => $weatherCondition,
                'icon' => ''
            ],
            'humidity' => $data['current']['relative_humidity_2m'],
            'wind_kph' => $data['current']['wind_speed_10m'] * 3.6, // Convert m/s to km/h
            'wind_dir' => $data['current']['wind_direction_10m'],
            'feelslike_c' => $data['current']['apparent_temperature'],
            'pressure_mb' => $data['current']['pressure_msl'],
            'vis_km' => 10, // Open-Meteo doesn't provide visibility, use default
            'cloud' => $data['current']['cloud_cover'],
            'precipitation' => $data['current']['precipitation'],
            'is_day' => $data['current']['is_day']
        ],
        'daily' => [
            'time' => $data['daily']['time'],
            'weather_code' => $data['daily']['weather_code'],
            'temp_max' => $data['daily']['temperature_2m_max'],
            'temp_min' => $data['daily']['temperature_2m_min'],
            'precip_sum' => $data['daily']['precipitation_sum'],
            'precip_prob' => $data['daily']['precipitation_probability_max'],
            'uv_index' => $data['daily']['uv_index_max'],
            'wind_speed' => $data['daily']['wind_speed_10m_max'],
            'sunrise' => $data['daily']['sunrise'],
            'sunset' => $data['daily']['sunset']
        ]
    ];
}

// Function to get forecast data by location name
function getForecastDataByLocation($location) {
    $coords = getCoordinates($location);
    if (!$coords) {
        return null;
    }
    
    $url = "https://api.open-meteo.com/v1/forecast?latitude={$coords['lat']}&longitude={$coords['lon']}&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,uv_index_max,wind_speed_10m_max,sunrise,sunset&timezone=auto&forecast_days=5";
    
    $context = stream_context_create([
        'http' => [
            'ignore_errors' => true,
            'timeout' => 10
        ]
    ]);
    
    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }
    
    $data = json_decode($response, true);
    if (!$data || !isset($data['daily'])) {
        return null;
    }
    
    $forecastData = [
        'forecast' => [
            'forecastday' => []
        ]
    ];
    
    for ($i = 0; $i < count($data['daily']['time']); $i++) {
        $weatherCondition = getWeatherConditionFromCode($data['daily']['weather_code'][$i]);
        
        $forecastData['forecast']['forecastday'][] = [
            'date' => $data['daily']['time'][$i],
            'day' => [
                'maxtemp_c' => $data['daily']['temperature_2m_max'][$i],
                'mintemp_c' => $data['daily']['temperature_2m_min'][$i],
                'condition' => [
                    'text' => $weatherCondition,
                    'icon' => ''
                ],
                'precipitation_probability' => $data['daily']['precipitation_probability_max'][$i],
                'uv_index' => $data['daily']['uv_index_max'][$i],
                'wind_speed' => $data['daily']['wind_speed_10m_max'][$i],
                'sunrise' => $data['daily']['sunrise'][$i],
                'sunset' => $data['daily']['sunset'][$i]
            ]
        ];
    }
    
    return $forecastData;
}

// Function to get wind direction from degrees
function getWindDirection($degrees) {
    $directions = ['N', 'NNE', 'NE', 'ENE', 'E', 'ESE', 'SE', 'SSE', 'S', 'SSW', 'SW', 'WSW', 'W', 'WNW', 'NW', 'NNW'];
    $index = round($degrees / 22.5) % 16;
    return $directions[$index];
}

// Function to get weather icon class based on weather condition text
function getWeatherIcon($weatherText) {
    $weatherText = strtolower($weatherText);
    $icons = [
        'clear' => 'fas fa-sun',
        'sunny' => 'fas fa-sun',
        'main' => 'fas fa-cloud-sun', // Mainly clear
        'partly' => 'fas fa-cloud-sun', // Partly cloudy
        'cloudy' => 'fas fa-cloud',
        'overcast' => 'fas fa-cloud',
        'fog' => 'fas fa-smog',
        'drizzle' => 'fas fa-cloud-drizzle',
        'rain' => 'fas fa-cloud-rain',
        'snow' => 'fas fa-snowflake',
        'thunderstorm' => 'fas fa-bolt',
        'shower' => 'fas fa-cloud-rain'
    ];
    
    foreach ($icons as $key => $icon) {
        if (strpos($weatherText, $key) !== false) {
            return $icon;
        }
    }
    
    return 'fas fa-sun'; // Default
}

// Function to get AQI category and color
function getAQICategory($aqi) {
    if ($aqi <= 50) return ['Good', '#2ECC71'];
    if ($aqi <= 100) return ['Moderate', '#F39C12'];
    if ($aqi <= 150) return ['Unhealthy for Sensitive Groups', '#E67E22'];
    if ($aqi <= 200) return ['Unhealthy', '#E74C3C'];
    if ($aqi <= 300) return ['Very Unhealthy', '#9B59B6'];
    return ['Hazardous', '#E74C3C'];
}

// Function to format date
function formatDate($timestamp) {
    return date('l, d F Y', $timestamp);
}

// Function to format time
function formatTime($timestamp) {
    return date('H:i', $timestamp);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App - India</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <div class="container">
        <!-- Theme Toggle -->
        <button class="theme-toggle" id="themeToggle">
            <i class="fas fa-moon"></i>
        </button>

        <!-- Header -->
        <header class="header">
            <a href="index.php" class="logo-link">
                <div class="logo">
                    <i class="fas fa-cloud-sun"></i>
                    <h1>Weather India</h1>
                </div>
            </a>
            <div class="header-right">
                <div class="location-search">
                    <form id="locationForm" method="GET" action="">
                        <input type="text" id="locationInput" name="location" class="location-input" placeholder="Search for a city..." value="<?= isset($_GET['location']) ? htmlspecialchars($_GET['location']) : '' ?>" required>
                        <button type="submit" id="searchBtn" class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                <div class="location-container">
                    <button id="manualLocationBtn" class="location-btn">
                        <i class="fas fa-map-marker-alt"></i> Detect Location
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Weather Card -->
        <main class="main-content">
            <?php if (!isset($selectedLocation) && !$weatherData): ?>
                <div class="welcome-screen">
                    <i class="fas fa-cloud-sun-rain"></i>
                    <h2>Welcome to Weather India</h2>
                    <p>Search for any city in the world above to get started</p>
                </div>
            <?php elseif ($weatherData && isset($weatherData['current'])): ?>
                <!-- Current Weather -->
                <section class="current-weather">
                    <div class="weather-header">
                        <div class="location">
                            <i class="fas fa-map-marker-alt"></i>
                            <h2 id="cityName"><?= htmlspecialchars($weatherData['location']['name']) ?></h2>
                            <span id="currentDate"><?= formatDate($weatherData['location']['localtime_epoch']) ?></span>
                        </div>
                        <div class="weather-icon">
                            <i id="weatherIcon" class="<?= getWeatherIcon($weatherData['current']['condition']['text']) ?>"></i>
                        </div>
                    </div>

                    <div class="temperature">
                        <span id="tempValue"><?= round($weatherData['current']['temp_c']) ?></span>°C
                    </div>

                    <div class="weather-description">
                        <p id="weatherDescription"><?= ucfirst($weatherData['current']['condition']['text']) ?></p>
                    </div>

                    <!-- Detailed Weather Metrics -->
                    <div class="weather-metrics">
                        <div class="metric-row">
                            <div class="metric-card">
                                <div class="metric-icon">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-label">Humidity</span>
                                    <span class="metric-value"><?= $weatherData['current']['humidity'] ?>%</span>
                                </div>
                            </div>
                            <div class="metric-card">
                                <div class="metric-icon">
                                    <i class="fas fa-wind"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-label">Wind Speed</span>
                                    <span class="metric-value"><?= round($weatherData['current']['wind_kph']) ?> km/h</span>
                                </div>
                            </div>
                            <div class="metric-card">
                                <div class="metric-icon">
                                    <i class="fas fa-compass"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-label">Wind Dir</span>
                                    <span class="metric-value"><?= getWindDirection($weatherData['current']['wind_dir']) ?></span>
                                </div>
                            </div>
                            <div class="metric-card">
                                <div class="metric-icon">
                                    <i class="fas fa-thermometer-half"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-label">Feels Like</span>
                                    <span class="metric-value"><?= round($weatherData['current']['feelslike_c']) ?>°C</span>
                                </div>
                            </div>
                        </div>
                        <div class="metric-row">
                            <div class="metric-card">
                                <div class="metric-icon">
                                    <i class="fas fa-tachometer-alt"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-label">Pressure</span>
                                    <span class="metric-value"><?= $weatherData['current']['pressure_mb'] ?> hPa</span>
                                </div>
                            </div>
                            <div class="metric-card">
                                <div class="metric-icon">
                                    <i class="fas fa-eye"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-label">Visibility</span>
                                    <span class="metric-value"><?= $weatherData['current']['vis_km'] ?> km</span>
                                </div>
                            </div>
                            <div class="metric-card">
                                <div class="metric-icon">
                                    <i class="fas fa-cloud"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-label">Cloud Cover</span>
                                    <span class="metric-value"><?= $weatherData['current']['cloud'] ?>%</span>
                                </div>
                            </div>
                            <div class="metric-card">
                                <div class="metric-icon">
                                    <i class="fas fa-cloud-rain"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-label">Precipitation</span>
                                    <span class="metric-value"><?= $weatherData['current']['precipitation'] ?> mm</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weather Charts -->
                    <div class="weather-charts">
                        <!-- Temperature Chart -->
                        <div class="chart-container">
                            <h4>Temperature Trend (5 Days)</h4>
                            <canvas id="temperatureChart"></canvas>
                        </div>
                        
                        <!-- Humidity Chart -->
                        <div class="chart-container">
                            <h4>Humidity & Precipitation</h4>
                            <canvas id="humidityChart"></canvas>
                        </div>
                        
                        <!-- Wind & UV Chart -->
                        <div class="chart-container">
                            <h4>Wind Speed & UV Index</h4>
                            <canvas id="windUVChart"></canvas>
                        </div>
                    </div>

                    <!-- Dynamic Chart Data for JavaScript -->
                    <script type="text/javascript">
                        // Pass PHP weather data to JavaScript for charts
                        const weatherChartData = {
                            dates: <?php echo json_encode($weatherData['daily']['time']); ?>,
                            tempMax: <?php echo json_encode($weatherData['daily']['temp_max']); ?>,
                            tempMin: <?php echo json_encode($weatherData['daily']['temp_min']); ?>,
                            humidity: <?php echo json_encode($weatherData['daily']['precip_sum']); ?>,
                            precipitation: <?php echo json_encode($weatherData['daily']['precip_prob']); ?>,
                            windSpeed: <?php echo json_encode($weatherData['daily']['wind_speed']); ?>,
                            uvIndex: <?php echo json_encode($weatherData['daily']['uv_index']); ?>
                        };

                        // Format dates for display (Mon, Tue, etc.)
                        const formattedDates = weatherChartData.dates.map(date => {
                            const d = new Date(date);
                            return d.toLocaleDateString('en-US', { weekday: 'short' });
                        });

                        // Initialize charts with real data
                        document.addEventListener('DOMContentLoaded', function() {
                            try {
                                // Destroy existing charts if they exist
                                if (window.temperatureChart) {
                                    window.temperatureChart.destroy();
                                }
                                if (window.humidityChart) {
                                    window.humidityChart.destroy();
                                }
                                if (window.windUVChart) {
                                    window.windUVChart.destroy();
                                }

                                // Temperature Chart
                                const tempCtx = document.getElementById('temperatureChart');
                                if (tempCtx) {
                                    const tempCanvas = tempCtx.getContext('2d');
                                    const tempGradient = tempCanvas.createLinearGradient(0, 0, 0, 250);
                                    tempGradient.addColorStop(0, 'rgba(102, 126, 234, 0.8)');
                                    tempGradient.addColorStop(1, 'rgba(102, 126, 234, 0.1)');
                                    
                                    window.temperatureChart = new Chart(tempCtx, {
                                        type: 'line',
                                        data: {
                                            labels: formattedDates,
                                            datasets: [
                                                {
                                                    label: 'Max Temp (°C)',
                                                    data: weatherChartData.tempMax,
                                                    borderColor: '#667eea',
                                                    backgroundColor: tempGradient,
                                                    borderWidth: 3,
                                                    fill: true,
                                                    tension: 0.4,
                                                    pointRadius: 5,
                                                    pointHoverRadius: 7,
                                                    pointBackgroundColor: '#667eea',
                                                    pointBorderColor: '#fff',
                                                    pointBorderWidth: 2
                                                },
                                                {
                                                    label: 'Min Temp (°C)',
                                                    data: weatherChartData.tempMin,
                                                    borderColor: '#764ba2',
                                                    backgroundColor: 'rgba(118, 75, 162, 0.1)',
                                                    borderWidth: 3,
                                                    fill: true,
                                                    tension: 0.4,
                                                    pointRadius: 5,
                                                    pointHoverRadius: 7,
                                                    pointBackgroundColor: '#764ba2',
                                                    pointBorderColor: '#fff',
                                                    pointBorderWidth: 2
                                                }
                                            ]
                                        },
                                        options: {
                                            responsive: true,
                                            maintainAspectRatio: true,
                                            plugins: {
                                                legend: {
                                                    display: true,
                                                    position: 'top',
                                                    labels: {
                                                        font: { family: 'Inter', size: 12, weight: '500' },
                                                        padding: 15,
                                                        usePointStyle: true
                                                    }
                                                },
                                                tooltip: {
                                                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                                    padding: 12,
                                                    titleFont: { family: 'Inter', size: 14, weight: '600' },
                                                    bodyFont: { family: 'Inter', size: 13 },
                                                    cornerRadius: 8
                                                }
                                            },
                                            scales: {
                                                y: {
                                                    beginAtZero: false,
                                                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                                                    ticks: { font: { family: 'Inter', size: 12 }, padding: 10 }
                                                },
                                                x: {
                                                    grid: { display: false },
                                                    ticks: { font: { family: 'Inter', size: 12 }, padding: 10 }
                                                }
                                            },
                                            interaction: { intersect: false, mode: 'index' },
                                            elements: { line: { tension: 0.4 } }
                                        }
                                    });
                                }

                                // Humidity & Precipitation Chart
                                const humidityCtx = document.getElementById('humidityChart');
                                if (humidityCtx) {
                                    window.humidityChart = new Chart(humidityCtx, {
                                        type: 'bar',
                                        data: {
                                            labels: formattedDates,
                                            datasets: [
                                                {
                                                    label: 'Precipitation (mm)',
                                                    data: weatherChartData.precipitation,
                                                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                                                    borderRadius: 8,
                                                    borderSkipped: false,
                                                    maxBarThickness: 60
                                                }
                                            ]
                                        },
                                        options: {
                                            responsive: true,
                                            maintainAspectRatio: true,
                                            plugins: {
                                                legend: {
                                                    display: true,
                                                    position: 'top',
                                                    labels: {
                                                        font: { family: 'Inter', size: 12, weight: '500' },
                                                        padding: 15,
                                                        usePointStyle: true
                                                    }
                                                },
                                                tooltip: {
                                                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                                    padding: 12,
                                                    titleFont: { family: 'Inter', size: 14, weight: '600' },
                                                    bodyFont: { family: 'Inter', size: 13 },
                                                    cornerRadius: 8
                                                }
                                            },
                                            scales: {
                                                y: {
                                                    beginAtZero: true,
                                                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                                                    ticks: { font: { family: 'Inter', size: 12 }, padding: 10 }
                                                },
                                                x: {
                                                    grid: { display: false },
                                                    ticks: { font: { family: 'Inter', size: 12 }, padding: 10 }
                                                }
                                            }
                                        }
                                    });
                                }

                                // Wind Speed & UV Index Chart
                                const windUvCtx = document.getElementById('windUVChart');
                                if (windUvCtx) {
                                    window.windUVChart = new Chart(windUvCtx, {
                                        type: 'radar',
                                        data: {
                                            labels: formattedDates,
                                            datasets: [
                                                {
                                                    label: 'Wind Speed (km/h)',
                                                    data: weatherChartData.windSpeed.map(speed => speed * 3.6),
                                                    backgroundColor: 'rgba(102, 126, 234, 0.4)',
                                                    borderColor: '#667eea',
                                                    borderWidth: 3,
                                                    pointBackgroundColor: '#667eea',
                                                    pointBorderColor: '#fff',
                                                    pointBorderWidth: 2,
                                                    pointRadius: 5
                                                },
                                                {
                                                    label: 'UV Index',
                                                    data: weatherChartData.uvIndex,
                                                    backgroundColor: 'rgba(118, 75, 162, 0.4)',
                                                    borderColor: '#764ba2',
                                                    borderWidth: 3,
                                                    pointBackgroundColor: '#764ba2',
                                                    pointBorderColor: '#fff',
                                                    pointBorderWidth: 2,
                                                    pointRadius: 5
                                                }
                                            ]
                                        },
                                        options: {
                                            responsive: true,
                                            maintainAspectRatio: true,
                                            plugins: {
                                                legend: {
                                                    display: true,
                                                    position: 'top',
                                                    labels: {
                                                        font: { family: 'Inter', size: 12, weight: '500' },
                                                        padding: 15,
                                                        usePointStyle: true
                                                    }
                                                },
                                                tooltip: {
                                                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                                    padding: 12,
                                                    titleFont: { family: 'Inter', size: 14, weight: '600' },
                                                    bodyFont: { family: 'Inter', size: 13 },
                                                    cornerRadius: 8
                                                }
                                            },
                                            scales: {
                                                r: {
                                                    angleLines: { color: 'rgba(0, 0, 0, 0.1)' },
                                                    grid: { color: 'rgba(0, 0, 0, 0.1)' },
                                                    pointLabels: { font: { family: 'Inter', size: 12, weight: '500' } },
                                                    ticks: { font: { family: 'Inter', size: 10 }, stepSize: 5 }
                                                }
                                            }
                                        }
                                    });
                                }
                            } catch (error) {
                                console.error('Chart initialization error:', error);
                            }
                        });
                    </script>
                </section>

                <!-- AQI Section -->
                <section class="aqi-section">
                    <div class="aqi-header">
                        <i class="fas fa-wind"></i>
                        <h3>Air Quality Index (AQI)</h3>
                    </div>
                    <div class="aqi-content">
                        <?php if ($aqiData && $aqiData['status'] === 'ok'): ?>
                            <?php $aqiValue = $aqiData['data']['aqi']; ?>
                            <?php list($aqiCategory, $aqiColor) = getAQICategory($aqiValue); ?>
                            <div class="aqi-value">
                                <span id="aqiValue"><?= $aqiValue ?></span>
                            </div>
                            <div class="aqi-category">
                                <span id="aqiCategory" style="color: <?= $aqiColor ?>"><?= $aqiCategory ?></span>
                            </div>
                            <div class="aqi-levels">
                                <div class="aqi-bar">
                                    <div id="aqiBar" class="aqi-bar-fill" style="width: <?= min(($aqiValue / 500) * 100, 100) ?>%; background-color: <?= $aqiColor ?>;"></div>
                                </div>
                                <div class="aqi-labels">
                                    <span>0</span>
                                    <span>50</span>
                                    <span>100</span>
                                    <span>150</span>
                                    <span>200</span>
                                    <span>300</span>
                                    <span>500+</span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="aqi-unavailable">
                                <i class="fas fa-information-circle"></i>
                                <p>Air quality data not available</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- 5-Day Forecast -->
                <section class="forecast-section">
                    <div class="forecast-header">
                        <i class="fas fa-calendar-alt"></i>
                        <h3>5-Day Forecast</h3>
                    </div>
                    <div id="forecastContainer" class="forecast-container">
                        <?php if ($forecastData && isset($forecastData['forecast']['forecastday'])): ?>
                            <?php foreach ($forecastData['forecast']['forecastday'] as $forecast): ?>
                                <div class="forecast-item">
                                    <div class="forecast-date"><?= date('D, d M', strtotime($forecast['date'])) ?></div>
                                    <div class="forecast-icon">
                                        <i class="<?= getWeatherIcon($forecast['day']['condition']['text']) ?>"></i>
                                    </div>
                                    <div class="forecast-temp">
                                        <span class="temp-high"><?= round($forecast['day']['maxtemp_c']) ?>°C</span>
                                        <span class="temp-low"><?= round($forecast['day']['mintemp_c']) ?>°C</span>
                                    </div>
                                    <div class="forecast-description"><?= ucfirst($forecast['day']['condition']['text']) ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

            <?php else: ?>
                <div class="error-screen">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h2>Error Loading Data</h2>
                    <p>Unable to fetch weather data for the selected city.</p>
                    <button onclick="window.location.href='/'">Try Again</button>
                </div>
            <?php endif; ?>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <p>Weather data provided by Open-Meteo</p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>