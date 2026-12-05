/**
 * assets/js/app.js
 * ---------------------------------------------------------
 * Simple JavaScript to update the weather smoothly
 * without reloading the whole web page.
 */

const searchForm = document.getElementById('search-form');
const cityInput = document.getElementById('city-input');
const searchBtn = document.getElementById('search-btn');
const cityChips = document.querySelectorAll('.city-chip');

const weatherCard = document.getElementById('weather-card');
const errorBox = document.getElementById('error-box');
const demoBanner = document.getElementById('demo-banner');

const cityNameEl = document.getElementById('city-name');
const weatherEmojiEl = document.getElementById('weather-emoji');
const temperatureEl = document.getElementById('temperature');
const descriptionEl = document.getElementById('weather-description');
const feelsLikeEl = document.getElementById('feels-like');
const humidityEl = document.getElementById('humidity');
const windSpeedEl = document.getElementById('wind-speed');

// Pick a matching emoji from the weather condition text
function pickEmoji(condition) {
    const text = (condition || '').toLowerCase();
    if (text.includes('clear') || text.includes('sun')) return '☀️';
    if (text.includes('cloud')) return '⛅';
    if (text.includes('rain') || text.includes('drizzle')) return '🌧️';
    if (text.includes('thunder') || text.includes('storm')) return '⛈️';
    if (text.includes('snow')) return '❄️';
    return '🌤️';
}

// Fetch weather from our PHP controller (index.php?action=fetch&city=...)
async function loadWeather(city) {
    const trimmedCity = city.trim();
    if (!trimmedCity) {
        showError('Please type a city name!');
        return;
    }

    searchBtn.textContent = 'Loading...';
    searchBtn.disabled = true;

    try {
        const response = await fetch('index.php?action=fetch&city=' + encodeURIComponent(trimmedCity));
        const data = await response.json();

        if (!data.success) {
            showError(data.error || 'Could not find that city.');
            return;
        }

        // Show or hide demo banner
        demoBanner.style.display = data.demo ? 'block' : 'none';

        // Update weather card with new numbers
        cityNameEl.textContent = data.country ? `${data.city}, ${data.country}` : data.city;
        weatherEmojiEl.textContent = pickEmoji(data.condition);
        temperatureEl.textContent = `${data.temperature}${data.unit_symbol}`;
        descriptionEl.textContent = data.description;
        feelsLikeEl.textContent = `${data.feels_like}${data.unit_symbol}`;
        humidityEl.textContent = `${data.humidity}%`;
        windSpeedEl.textContent = `${data.wind_speed} ${data.wind_unit}`;

        errorBox.style.display = 'none';
        weatherCard.style.display = 'block';
    } catch (err) {
        showError('Something went wrong. Please make sure the PHP server is running.');
    } finally {
        searchBtn.textContent = 'Search';
        searchBtn.disabled = false;
    }
}

function showError(message) {
    errorBox.textContent = message;
    errorBox.style.display = 'block';
    weatherCard.style.display = 'none';
}

// Handle search form submit
searchForm.addEventListener('submit', function (event) {
    event.preventDefault();
    loadWeather(cityInput.value);
});

// Handle quick city buttons
cityChips.forEach(function (button) {
    button.addEventListener('click', function () {
        const chosenCity = button.getAttribute('data-city');
        cityInput.value = chosenCity;
        loadWeather(chosenCity);
    });
});

