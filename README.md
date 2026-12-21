# 🌤️ WeatherCast — Google-Style Weather Dashboard

A modern, Google Weather-inspired dashboard built using **only HTML, CSS, JavaScript, and PHP** in a clean **Modular MVC** structure — **no Python, no ML, and no external weather API key required**.

---

## ✨ Features Included
- **Google-Style Glassmorphic Dashboard**: Dynamic Day & Night sky themes (`Clear`, `Clouds`, `Rain`, `Thunderstorm`, `Snow`, `Night`) with real city local time calculated from each city's timezone.
- **Animated Weather Background (`<canvas>`)**: Sunbeams & floating light motes, drifting clouds, slanted rain, lightning flashes, falling snow, and starry night + glowing moon — plus a **Sky** switcher (`Auto`, `Sun`, `Clouds`, `Rain`, `Storm`, `Snow`, `Night`) to preview any animation live.
- **Web Audio Ambient Soundscapes (`🔇 Sound` / `🔊 Sound On`)**: Synthesized directly in JavaScript with zero external audio files:
  - **Clear Day**: Birds chirping + soft breeze
  - **Night**: Owl hooting + night crickets + gentle breeze
  - **Snow**: Winter wind + icy crystal chimes
  - **Rain / Thunderstorm**: Steady rain + deep thunder rumbles
  - **Clouds**: Modulated wind gusts
- **Interactive Weather Map**: Powered by Leaflet & OpenStreetMap with clickable city temperature pins and click-anywhere-on-map coordinate weather.
- **24-Hour Interactive Chart, Timeline & City Comparison**: Pure HTML5 `<canvas>` curve chart with hover tooltips, `Temp / Rain % / Wind` tabs, timeline scrubber slider, clickable hourly cards, and **side-by-side City-vs-City comparison**.
- **7-Day Prediction**: Google-style forecast list with min/max color-gradient temperature range bars and rain probability.
- **SVG Gauges, Alerts, Favorites & Live Add City**:
  - Animated SVG Wind Compass & Humidity / AQI semi-circular gauges + Sunrise/Sunset SVG arc
  - Smart dismissible weather alert banners (Thunderstorm, Snow/Cold, Heat, High UV, AQI, Wind)
  - Search autocomplete dropdown & `☆ Pin` favorites saved in `localStorage`
  - **+ Add City** modal that saves custom cities to `data/custom_cities.json` via PHP

---

## 📁 Project Structure (Modular MVC)

```text
webcca/
├── .env                            # Local settings (DEFAULT_CITY, WEATHER_UNITS)
├── .env.example                    # Template for .env
├── .gitignore                      # Keeps .env private if using Git
├── index.php                       # Front door (starts the app)
├── config.php                      # Reads settings from .env
├── data/
│   ├── cities.php                  # Built-in city dataset (coords, timezone, weather)
│   └── custom_cities.json          # Created automatically when adding cities via "+ Add City"
├── models/
│   └── WeatherModel.php            # Pure PHP weather engine (current, 24h, 7-day, alerts)
├── controllers/
│   └── WeatherController.php       # Handles city search, map clicks, and "+ Add City" POST
├── views/
│   └── dashboard.php               # Google-style HTML dashboard & Add City modal
├── assets/
│   ├── css/style.css               # Day/Night glassmorphic themes & responsive layout
│   └── js/
│       ├── animations.js           # Full-screen animated weather canvas
│       ├── charts.js               # 24-hour curve chart + dual-city comparison
│       ├── map.js                  # Interactive Leaflet weather map
│       └── app.js                  # Main UI controller, autocomplete, sound & gauges
└── README.md                       # Project documentation (this file)
```

---

## ⚙️ Configuration (`.env`)

If `.env` does not exist yet, copy `.env.example` to `.env`:

```env
DEFAULT_CITY=Bangalore
WEATHER_UNITS=metric
```

- `DEFAULT_CITY`: City loaded when the dashboard first opens (e.g., `Bangalore`, `Delhi`, `London`, `Tokyo`).
- `WEATHER_UNITS`: `metric` for Celsius (`°C`) or `imperial` for Fahrenheit (`°F`).

---

## 🚀 How to Run Live

### Option A: PHP Built-in Server (Fastest)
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

### Option B: XAMPP / WAMP / MAMP
1. Copy the `webcca` folder into `htdocs` (e.g., `C:\xampp\htdocs\webcca`).
2. Start **Apache** from the control panel.
3. Visit `http://localhost/webcca` in your browser.

---

## 🎓 Examiner Demo Cheatsheet
- **Preview any weather animation & sound live:** Click `☀️ Sun`, `⛅ Clouds`, `🌧️ Rain`, `⛈️ Storm`, `❄️ Snow`, or `🌙 Night` in the **Sky** bar, and click `🔇 Sound` to hear matching ambient audio.
- **Add a new city live:** Click **+ Add City** in the top bar, fill in the form, and submit — PHP saves it to `data/custom_cities.json` and adds it to the map and search autocomplete.
- **Compare two cities:** Select any city in the **⚖️ Compare** dropdown above the 24-hour chart.
- **Change default city or unit:** Edit `DEFAULT_CITY` or `WEATHER_UNITS` in `.env` and refresh.
