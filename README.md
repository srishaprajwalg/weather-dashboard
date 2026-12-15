# 🌤️ WeatherCast — Google-Style Weather Dashboard

A modern, Google Weather-inspired dashboard built using **only HTML, CSS, JavaScript, and PHP** in a clean **Modular MVC** structure — **no Python, no ML, and no external weather API key required**.

---

## ✨ Features Included
- **Google-Style Glassmorphic Dashboard**: Dynamic sky themes that adapt to the weather (`Clear`, `Clouds`, `Rain`, `Thunderstorm`, `Snow`).
- **Animated Weather Background (`<canvas>`)**: Sunbeams & floating motes, drifting clouds, slanted rain, lightning flashes, and falling snow — plus a **Sky Effect** switcher in the toolbar so you can preview any animation live!
- **Interactive Weather Map**: Powered by Leaflet & OpenStreetMap with clickable city temperature pins and click-anywhere-on-map coordinate weather.
- **24-Hour Interactive Chart & Timeline**: Pure HTML5 Canvas curve chart with hover tooltips, `Temperature / Rain % / Wind` tabs, timeline scrubber slider, and clickable hourly cards.
- **7-Day Prediction**: Google-style forecast list with min/max color-gradient temperature range bars and rain probability.
- **Extra Insights**: Sunrise/Sunset SVG sun-path arc, Air Quality (AQI), UV Index, Pressure, °C/°F instant toggle, and rule-based smart advice.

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
