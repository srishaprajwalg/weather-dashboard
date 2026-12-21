# 🌤️ WeatherCast — Google-Style Weather Dashboard

A modern, Google Weather-inspired dashboard built using **only HTML, CSS, JavaScript, and PHP** in a clean **Modular MVC** structure — **no Python, no ML, and no external weather API key required**.

---

## ✨ Features Included
- **Google-Style Glassmorphic Dashboard**: Dynamic Day & Night sky themes (`Clear`, `Clouds`, `Rain`, `Thunderstorm`, `Snow`, `Night`) with real city local time.
- **Animated Weather Background (`<canvas>`)**: Sunbeams & light motes, drifting clouds, slanted rain, lightning flashes, falling snow, and starry night + glowing moon — plus a **Sky** switcher to preview any animation live!
- **Interactive Weather Map**: Powered by Leaflet & OpenStreetMap with clickable city temperature pins and click-anywhere-on-map coordinate weather.
- **24-Hour Interactive Chart, Timeline & City Comparison**: Pure HTML5 Canvas curve chart with hover tooltips, `Temp / Rain % / Wind` tabs, timeline scrubber slider, clickable hourly cards, and **side-by-side City-vs-City comparison**.
- **7-Day Prediction**: Google-style forecast list with min/max color-gradient temperature range bars and rain probability.
- **SVG Gauges, Alerts, Favorites, Sound & Add City**: Animated SVG Wind Compass & Humidity/AQI semi-circular gauges, Sunrise/Sunset arc, smart weather alert banners, search autocomplete, `localStorage` pinned favorites, Web Audio ambient sound toggle, and a **+ Add City** modal saved to `data/custom_cities.json` via PHP.

---

## 📁 Project Structure (Modular MVC)

```text
webcca/
├── index.php                       # Front door (starts the app)
├── config.php                      # Reads .env settings (DEFAULT_CITY, WEATHER_UNITS)
├── data/
│   └── cities.php                  # Local built-in city dataset (easy to edit!)
├── models/
│   └── WeatherModel.php            # Pure PHP weather engine (current, 24h, 7-day)
├── controllers/
│   └── WeatherController.php       # Handles city search, map clicks, and JSON API
├── views/
│   └── dashboard.php               # Google-style HTML dashboard
├── assets/
│   ├── css/style.css               # Glassmorphic themes & responsive layout
│   └── js/
│       ├── animations.js           # Full-screen animated weather canvas
│       ├── charts.js               # 24-hour interactive curve chart
│       ├── map.js                  # Interactive Leaflet weather map
│       └── app.js                  # Main UI controller
└── README.md
```

---

## 🚀 How to Run Live

1. Open your terminal inside `/home/user/webcca`:
   ```bash
   cd /home/user/webcca
   php -S localhost:8000
   ```
2. Open your browser and visit:
   ```text
   http://localhost:8000
   ```
3. To stop the server, press `Ctrl + C`.
