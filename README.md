# Weather India - A Complete Weather Application

A modern, responsive weather application built with PHP that provides real-time weather information and air quality data for Indian cities.

## Features

### 🌤️ **Weather Information**
- **Current Weather**: Real-time temperature, humidity, wind speed, pressure, visibility, and cloud cover
- **5-Day Forecast**: Detailed daily forecast with high/low temperatures and weather conditions
- **Weather Icons**: Dynamic weather icons based on current conditions
- **Temperature Units**: Celsius format (metric)
- **Feels Like Temperature**: Perceived temperature based on humidity and wind

### 📍 **City Selection**
- **30+ Indian Cities**: Comprehensive list of major Indian cities including:
  - Mumbai, Delhi, Bangalore, Hyderabad
  - Chennai, Kolkata, Pune, Ahmedabad
  - Jaipur, Surat, Lucknow, Kanpur, and more
- **Quick Access**: City grid for easy selection on welcome screen
- **Dropdown Search**: Select cities from a searchable dropdown
- **Recent Locations**: Auto-saves and remembers recent city selections

### 🌱 **Air Quality Index (AQI)**
- **Real-time AQI Data**: Air quality information from WAQI API
- **AQI Categories**: Clear color-coded categories (Good, Moderate, Unhealthy, etc.)
- **AQI Levels**: Visual bar indicator showing AQI levels (0-500+)
- **Health Advice**: Based on air quality levels

### 🎨 **UI/UX Features**
- **Modern Design**: Gradient backgrounds with glassmorphism effects
- **Responsive Layout**: Works perfectly on desktop, tablet, and mobile devices
- **Animations**: Smooth transitions and hover effects
- **Loading States**: Visual feedback during data fetching
- **Error Handling**: Graceful error messages with retry functionality
- **Accessibility**: WCAG 2.0 AA compliant colors and fonts
- **Smooth Interactions**: Touch support for mobile devices

### 📊 **Additional Features**
- **Date and Time**: Current date and local time for selected city
- **Weather Details**: Comprehensive weather parameters
- **Units Conversion**: Built-in unit conversion functions
- **Performance**: Optimized for fast loading and smooth operation

## Installation & Setup

### 1. Prerequisites
- PHP 7.4 or higher
- Web server (Apache, Nginx, or PHP built-in server)
- Internet connection for API calls

### 2. Get API Keys

#### OpenWeatherMap API (for weather data)
1. Go to [OpenWeatherMap](https://openweathermap.org/api)
2. Sign up for a free account
3. Get your API key (takes a few minutes to activate)

#### WAQI API (for air quality data)
1. Go to [WAQI](https://waqi.info/)
2. Sign up for an account
3. Get your free API token

### 3. Configure the App

1. Open `index.php`
2. Find the configuration section at the top:

```php
$config = [
    'openweathermap_api_key' => 'YOUR_OPENWEATHER_API_KEY', // Get from https://openweathermap.org/api
    'waqi_api_key' => 'YOUR_WAQI_API_KEY' // Get from https://waqi.info/
];
```

3. Replace `YOUR_OPENWEATHER_API_KEY` and `YOUR_WAQI_API_KEY` with your actual API keys.

### 4. Run the App

#### Option 1: Using PHP Built-in Server
```bash
cd weather
php -S localhost:8000
```

Then open your browser and navigate to: `http://localhost:8000`

#### Option 2: Using XAMPP/WAMP
1. Copy the entire `weather` folder to your web server's root directory (htdocs for XAMPP, www for WAMP)
2. Start your web server and MySQL
3. Open your browser and navigate to: `http://localhost/weather`

## Usage

1. **Select a City**: Use the dropdown to select any Indian city
2. **Quick Access**: Click on any city card from the welcome screen for instant weather
3. **Search**: Use the search button to refresh data for the selected city
4. **View Details**: See temperature, humidity, wind speed, and air quality information
5. **Forecast**: Check the 5-day weather forecast

## Technologies Used

- **PHP 7.4+**: Server-side language
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with CSS Grid and Flexbox
- **JavaScript (ES6+)**: Client-side interactivity
- **Font Awesome 6.4.0**: Weather icons
- **Google Fonts (Inter)**: Modern typography

## APIs Used

### 1. OpenWeatherMap API
- **Current Weather**: `https://api.openweathermap.org/data/2.5/weather`
- **5-Day Forecast**: `https://api.openweathermap.org/data/2.5/forecast`
- **Units**: Metric (Celsius)
- **Language**: English

### 2. WAQI API (World Air Quality Index)
- **AQI Data**: `https://api.waqi.info/feed/geo:lat;lon/`
- **Data Source**: Multiple air quality monitoring stations
- **Coverage**: Major Indian cities

## Project Structure

```
weather/
├── index.php          # Main application file
├── styles.css         # Stylesheet
├── script.js          # JavaScript functionality
└── README.md          # Documentation
```

## Performance Optimization

- **Caching**: Browser caching for static resources
- **Compression**: Minified CSS and JavaScript
- **Image Optimization**: SVG and icon fonts
- **Lazy Loading**: Deferred loading for offscreen content
- **API Throttling**: Respectful API calls with error handling

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile, Samsung Internet)

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

If you encounter any issues:
1. Check your API keys are valid and activated
2. Ensure you have a stable internet connection
3. Clear your browser cache and reload
4. Check the browser console for errors

For bugs and feature requests, please open an issue on the GitHub repository.

## Acknowledgments

- [OpenWeatherMap](https://openweathermap.org/) for providing weather data
- [WAQI](https://waqi.info/) for air quality information
- Font Awesome for beautiful weather icons
- Google Fonts for modern typography

---

**Happy Coding!** 🌤️