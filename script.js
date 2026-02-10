// Weather App JavaScript

// Theme Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;

    // Check for saved theme preference or default to light
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        body.classList.add('dark-theme');
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }

    // Toggle theme
    themeToggle.addEventListener('click', function() {
        body.classList.toggle('dark-theme');
        const isDark = body.classList.contains('dark-theme');
        themeToggle.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
});

// DOM Elements
const locationInput = document.getElementById('locationInput');
const searchBtn = document.getElementById('searchBtn');
const weatherContainer = document.getElementById('weatherContainer');
const loading = document.getElementById('loading');
const error = document.getElementById('error');
const errorMessage = document.getElementById('errorMessage');
const retryBtn = document.getElementById('retryBtn');

// Search functionality
if (document.getElementById('locationForm')) {
    document.getElementById('locationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const locationInput = document.getElementById('locationInput');
        const location = locationInput.value.trim();
        if (location) {
            window.location.href = `?location=${encodeURIComponent(location)}`;
        }
    });
}

// Get user's current location on startup if no location is specified
document.addEventListener('DOMContentLoaded', function() {
    // Check if location is already specified in URL
    const urlParams = new URLSearchParams(window.location.search);
    if (!urlParams.has('location')) {
        // Try to get user's location
        if (navigator.geolocation) {
            console.log('Geolocation available, attempting to get user location...');
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    console.log('Location obtained:', position.coords.latitude, position.coords.longitude);
                    // Reverse geocode coordinates to get location name
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    // Use Nominatim reverse geocoding API (free and open source)
                    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json&zoom=10&addressdetails=1`)
                        .then(response => {
                            console.log('Nominatim response status:', response.status);
                            return response.json();
                        })
                        .then(data => {
                            console.log('Geocoding response:', data);
                            if (data && data['address']) {
                                // Try to get city name - check various address components
                                let locationName = data['address']['city'] || 
                                                 data['address']['town'] || 
                                                 data['address']['village'] || 
                                                 data['address']['municipality'] || 
                                                 data['address']['county'];
                                 
                                if (locationName) {
                                    console.log('Location name:', locationName);
                                    window.location.href = `?location=${encodeURIComponent(locationName)}`;
                                } else {
                                    console.error('No city/town name found in address:', data['address']);
                                    window.location.href = '?location=Delhi';
                                }
                            } else {
                                console.error('No address in geocoding response');
                                window.location.href = '?location=Delhi';
                            }
                        })
                        .catch(error => {
                            console.error('Error reverse geocoding:', error);
                            window.location.href = '?location=Delhi';
                        });
                },
                function(error) {
                    console.error('Error getting location:', error);
                    console.error('Error code:', error.code);
                    console.error('Error message:', error.message);
                    
                    // Show user-friendly message based on error type
                    let fallbackLocation = 'Delhi';
                    if (error.code === error.PERMISSION_DENIED) {
                        console.log('Location access denied by user, using default location');
                        // Show a gentle notification to the user
                        const notification = document.createElement('div');
                        notification.style.cssText = `
                            position: fixed;
                            bottom: 20px;
                            left: 50%;
                            transform: translateX(-50%);
                            background: #ff6b6b;
                            color: white;
                            padding: 15px 20px;
                            border-radius: 10px;
                            font-family: 'Inter', sans-serif;
                            z-index: 1000;
                            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                        `;
                        notification.innerHTML = `
                            <i class="fas fa-info-circle"></i> 
                            Location access denied. Showing weather for Delhi (default). 
                            Search for your city to see local weather.
                        `;
                        document.body.appendChild(notification);
                        
                        // Remove notification after 5 seconds
                        setTimeout(() => {
                            if (notification.parentNode) {
                                notification.parentNode.removeChild(notification);
                            }
                        }, 5000);
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        console.log('Location unavailable, using default location');
                    } else if (error.code === error.TIMEOUT) {
                        console.log('Location request timed out, using default location');
                    }
                    
                    window.location.href = `?location=${fallbackLocation}`;
                },
                {
                    timeout: 10000, // 10 second timeout
                    maximumAge: 86400000, // 1 day cache
                    enableHighAccuracy: false
                }
            );
        } else {
            console.log('Geolocation not supported');
            // Fallback to default location if geolocation not supported
            window.location.href = '?location=Delhi';
        }
    } else {
        console.log('Location already specified in URL');
    }
});

// Add a manual location detection button
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('manualLocationBtn')) {
        document.getElementById('manualLocationBtn').addEventListener('click', function() {
            if (navigator.geolocation) {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Detecting...';
                this.disabled = true;
                
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;
                        console.log('Coordinates obtained:', lat, lon);
                        
                        // Use Nominatim reverse geocoding API (free and open source)
                        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json&zoom=10&addressdetails=1`)
                            .then(response => {
                                console.log('Nominatim response status:', response.status);
                                return response.json();
                            })
                            .then(data => {
                                console.log('Nominatim response:', data);
                                if (data && data['address']) {
                                    // Try to get city name - check various address components
                                    let locationName = data['address']['city'] || 
                                                     data['address']['town'] || 
                                                     data['address']['village'] || 
                                                     data['address']['municipality'] || 
                                                     data['address']['county'];
                                     
                                    if (locationName) {
                                        console.log('Found location name:', locationName);
                                        window.location.href = `?location=${encodeURIComponent(locationName)}`;
                                    } else {
                                        console.error('No city/town name found in address:', data['address']);
                                        alert('Could not determine your city from coordinates');
                                        document.getElementById('manualLocationBtn').innerHTML = '<i class="fas fa-map-marker-alt"></i> Detect Location';
                                        document.getElementById('manualLocationBtn').disabled = false;
                                    }
                                } else {
                                    console.error('No address in geocoding response');
                                    alert('Could not determine your city from coordinates');
                                    document.getElementById('manualLocationBtn').innerHTML = '<i class="fas fa-map-marker-alt"></i> Detect Location';
                                    document.getElementById('manualLocationBtn').disabled = false;
                                }
                            })
                            .catch(error => {
                                console.error('Error reverse geocoding:', error);
                                alert('Could not determine your city. Please check your internet connection.');
                                document.getElementById('manualLocationBtn').innerHTML = '<i class="fas fa-map-marker-alt"></i> Detect Location';
                                document.getElementById('manualLocationBtn').disabled = false;
                            });
                    },
                    function(error) {
                        console.error('Error getting location:', error);
                        let errorMessage = 'Unable to detect location';
                        if (error.code === error.PERMISSION_DENIED) {
                            errorMessage = 'Location access denied. Please allow location access in your browser settings.';
                        } else if (error.code === error.POSITION_UNAVAILABLE) {
                            errorMessage = 'Location information is unavailable';
                        } else if (error.code === error.TIMEOUT) {
                            errorMessage = 'Location request timed out';
                        }
                        
                        alert(errorMessage);
                        document.getElementById('manualLocationBtn').innerHTML = '<i class="fas fa-map-marker-alt"></i> Detect Location';
                        document.getElementById('manualLocationBtn').disabled = false;
                    },
                    {
                        timeout: 10000,
                        maximumAge: 60000,
                        enableHighAccuracy: true
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser');
            }
        });
    }
});

// Retry button
if (retryBtn) {
    retryBtn.addEventListener('click', function() {
        location.reload();
    });
}

// Initialize Charts
document.addEventListener('DOMContentLoaded', function() {
    // Initialize temperature chart
    if (document.getElementById('temperatureChart')) {
        initTemperatureChart();
    }
    
    // Initialize humidity chart
    if (document.getElementById('humidityChart')) {
        initHumidityChart();
    }
    
    // Initialize wind & UV chart
    if (document.getElementById('windUVChart')) {
        initWindUVChart();
    }
});

// Temperature Chart
function initTemperatureChart() {
    const ctx = document.getElementById('temperatureChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 250);
    gradient.addColorStop(0, 'rgba(102, 126, 234, 0.8)');
    gradient.addColorStop(1, 'rgba(102, 126, 234, 0.1)');
    
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
            datasets: [
                {
                    label: 'Max Temp (°C)',
                    data: [25, 26, 27, 27, 27],
                    borderColor: '#667eea',
                    backgroundColor: gradient,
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
                    data: [18, 19, 20, 20, 21],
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
                        font: {
                            family: 'Inter',
                            size: 12,
                            weight: '500'
                        },
                        padding: 15,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        family: 'Inter',
                        size: 14,
                        weight: '600'
                    },
                    bodyFont: {
                        family: 'Inter',
                        size: 13
                    },
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 15,
                    max: 30,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12
                        },
                        padding: 10
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12
                        },
                        padding: 10
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            elements: {
                line: {
                    tension: 0.4
                }
            }
        }
    });
}

// Humidity Chart
function initHumidityChart() {
    const ctx = document.getElementById('humidityChart').getContext('2d');
    
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
            datasets: [
                {
                    label: 'Humidity (%)',
                    data: [65, 69, 72, 70, 68],
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 60
                },
                {
                    label: 'Precipitation (mm)',
                    data: [0, 2, 5, 3, 1],
                    backgroundColor: 'rgba(118, 75, 162, 0.6)',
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
                        font: {
                            family: 'Inter',
                            size: 12,
                            weight: '500'
                        },
                        padding: 15,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        family: 'Inter',
                        size: 14,
                        weight: '600'
                    },
                    bodyFont: {
                        family: 'Inter',
                        size: 13
                    },
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12
                        },
                        padding: 10
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12
                        },
                        padding: 10
                    }
                }
            }
        }
    });
}

// Wind & UV Chart
function initWindUVChart() {
    const ctx = document.getElementById('windUVChart').getContext('2d');
    
    const chart = new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
            datasets: [
                {
                    label: 'Wind Speed (km/h)',
                    data: [15, 20, 25, 22, 18],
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
                    data: [4, 5, 6, 5, 4],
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
                        font: {
                            family: 'Inter',
                            size: 12,
                            weight: '500'
                        },
                        padding: 15,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        family: 'Inter',
                        size: 14,
                        weight: '600'
                    },
                    bodyFont: {
                        family: 'Inter',
                        size: 13
                    },
                    cornerRadius: 8
                }
            },
            scales: {
                r: {
                    angleLines: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    pointLabels: {
                        font: {
                            family: 'Inter',
                            size: 12,
                            weight: '500'
                        }
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 10
                        },
                        stepSize: 5
                    }
                }
            }
        }
    });
}

// Smooth scroll for city cards
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth hover effect to city cards
    const cityCards = document.querySelectorAll('.city-card');
    cityCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Add smooth hover effect to forecast items
    const forecastItems = document.querySelectorAll('.forecast-item');
    forecastItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
        });
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Add smooth hover effect to weather details
    const detailItems = document.querySelectorAll('.detail-item');
    detailItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
        });
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Animated counter for temperature and other values
    animateNumbers();
});

// Animated counter for temperature and other values
function animateNumbers() {
    const animatedElements = document.querySelectorAll('.temperature span, .aqi-value span');
    
    animatedElements.forEach(element => {
        const targetValue = parseInt(element.textContent);
        const duration = 1000; // 1 second
        const steps = 60;
        const stepValue = targetValue / steps;
        let currentValue = 0;
        
        const timer = setInterval(() => {
            currentValue += stepValue;
            if (currentValue >= targetValue) {
                element.textContent = targetValue;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(currentValue);
            }
        }, duration / steps);
    });
}

// Weather icon animation based on weather condition
function animateWeatherIcon() {
    const weatherIcon = document.getElementById('weatherIcon');
    if (!weatherIcon) return;
    
    const weatherClass = weatherIcon.className;
    
    // Add appropriate animation based on weather type
    if (weatherClass.includes('fa-sun')) {
        weatherIcon.style.animation = 'pulse 2s infinite';
    } else if (weatherClass.includes('fa-cloud-rain') || weatherClass.includes('fa-cloud-drizzle')) {
        weatherIcon.style.animation = 'spin 3s linear infinite';
    } else if (weatherClass.includes('fa-bolt')) {
        weatherIcon.style.animation = 'flash 1s infinite';
    } else if (weatherClass.includes('fa-smog')) {
        weatherIcon.style.animation = 'fade 2s infinite';
    }
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.05); }
    }
    
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    @keyframes flash {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    @keyframes fade {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .current-weather,
    .aqi-section,
    .forecast-section {
        animation: slideIn 0.5s ease-out;
    }
    
    .weather-details .detail-item:nth-child(1) { animation-delay: 0.1s; }
    .weather-details .detail-item:nth-child(2) { animation-delay: 0.2s; }
    .weather-details .detail-item:nth-child(3) { animation-delay: 0.3s; }
    .weather-details .detail-item:nth-child(4) { animation-delay: 0.4s; }
    .weather-details .detail-item:nth-child(5) { animation-delay: 0.5s; }
    .weather-details .detail-item:nth-child(6) { animation-delay: 0.6s; }
    
    .forecast-item:nth-child(1) { animation-delay: 0.1s; }
    .forecast-item:nth-child(2) { animation-delay: 0.2s; }
    .forecast-item:nth-child(3) { animation-delay: 0.3s; }
    .forecast-item:nth-child(4) { animation-delay: 0.4s; }
    .forecast-item:nth-child(5) { animation-delay: 0.5s; }
`;
document.head.appendChild(style);

// Loading state management
function showLoading() {
    if (loading) {
        loading.classList.remove('hidden');
        weatherContainer.classList.add('hidden');
        error.classList.add('hidden');
    }
}

function hideLoading() {
    if (loading) {
        loading.classList.add('hidden');
    }
}

function showError(message) {
    if (error) {
        errorMessage.textContent = message;
        error.classList.remove('hidden');
        weatherContainer.classList.add('hidden');
        loading.classList.add('hidden');
    }
}

// Weather units conversion helper functions
function convertCelsiusToFahrenheit(celsius) {
    return Math.round((celsius * 9/5) + 32);
}

function convertKphToMph(kph) {
    return Math.round(kph * 0.621371);
}

// Time and date formatting
function formatDate(timestamp) {
    const date = new Date(timestamp * 1000);
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('en-IN', options);
}

function formatTime(timestamp) {
    const date = new Date(timestamp * 1000);
    return date.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
}

// Debounce function for better performance
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Handle window resize
window.addEventListener('resize', debounce(() => {
    console.log('Window resized');
}, 250));

// Add touch support for better mobile experience
let touchStartX = 0;
let touchEndX = 0;

document.addEventListener('touchstart', function(event) {
    touchStartX = event.changedTouches[0].screenX;
});

document.addEventListener('touchend', function(event) {
    touchEndX = event.changedTouches[0].screenX;
    handleSwipe();
});

function handleSwipe() {
    if (Math.abs(touchStartX - touchEndX) < 50) return;
    
    const forecastContainer = document.querySelector('.forecast-container');
    if (forecastContainer && window.innerWidth <= 768) {
        if (touchEndX < touchStartX) {
            // Swipe left - show next forecast
            console.log('Swipe left');
        } else {
            // Swipe right - show previous forecast
            console.log('Swipe right');
        }
    }
}

// Analytics - track user interactions (for improvement purposes)
let interactions = {
    locationSearch: 0,
    searchBtn: 0,
    retryBtn: 0
};

document.addEventListener('click', function(event) {
    if (event.target.closest('.search-btn')) {
        interactions.searchBtn++;
        console.log('Search button clicked');
    } else if (event.target.closest('.retry-btn')) {
        interactions.retryBtn++;
        console.log('Retry button clicked');
    }
});

// Keyboard navigation for location input
if (locationInput) {
    locationInput.addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            const location = this.value.trim();
            if (location) {
                window.location.href = `?location=${encodeURIComponent(location)}`;
            }
        }
    });
}

// Add some easter eggs
document.addEventListener('keydown', function(event) {
    // Press 'c' to clear all local storage
    if (event.key === 'c' && event.ctrlKey) {
        localStorage.clear();
        console.log('Local storage cleared');
    }
});

// Performance monitoring
if ('performance' in window) {
    window.addEventListener('load', function() {
        const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
        console.log(`Page loaded in ${loadTime}ms`);
    });
}

// Initialize animations
document.addEventListener('DOMContentLoaded', function() {
    animateWeatherIcon();
});