<div align="center">

  <h1>🌤️ WeatherCast — Google-Style Weather Dashboard</h1>
  <p>
    <strong>A modern, interactive Google Weather-inspired dashboard built with pure HTML, CSS, JavaScript, and PHP.</strong><br/>
    <em>No Python • No Machine Learning • No External Weather API Key Required</em>
  </p>

  <p>
    <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5" />
    <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" />
    <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript" />
    <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
    <img src="https://img.shields.io/badge/Architecture-Modular%20MVC-00B894?style=for-the-badge" alt="Modular MVC" />
  </p>

  <p>
    <a href="#-screenshots">Screenshots</a> •
    <a href="#-features">Features</a> •
    <a href="#-project-structure">Project Structure</a> •
    <a href="#-how-to-run-live">How to Run Live</a> •
    <a href="#-examiner-demo-cheatsheet">Examiner Cheatsheet</a>
  </p>

</div>

<hr />

<h2 id="-screenshots">📸 Screenshots</h2>

<div align="center">
  <h3>Main Google-Style Dashboard (Bangalore)</h3>
  <img src="docs/screenshots/dashboard-bangalore.png" alt="WeatherCast Main Dashboard - Bangalore" width="92%" />
</div>

<br />

<table>
  <tr>
    <td align="center" width="50%">
      <strong>⛈️ Thunderstorm Alert &amp; Storm Sky (Singapore)</strong><br /><br />
      <img src="docs/screenshots/dashboard-singapore-storm.png" alt="Singapore Thunderstorm View" width="100%" />
    </td>
    <td align="center" width="50%">
      <strong>❄️ Snow Theme &amp; Cold Advisory (Reykjavik)</strong><br /><br />
      <img src="docs/screenshots/dashboard-reykjavik-snow.png" alt="Reykjavik Snow View" width="100%" />
    </td>
  </tr>
</table>

<hr />

<h2 id="-features">✨ Features</h2>

<table>
  <thead>
    <tr>
      <th align="left">Feature</th>
      <th align="left">Description</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>🎨 Dynamic Day &amp; Night Themes</strong></td>
      <td>Glassmorphic UI that adapts automatically to <code>Clear</code>, <code>Clouds</code>, <code>Rain</code>, <code>Thunderstorm</code>, <code>Snow</code>, and <code>Night</code> based on each city's local timezone.</td>
    </tr>
    <tr>
      <td><strong>🌌 Animated Weather Canvas</strong></td>
      <td>Full-screen HTML5 <code>&lt;canvas&gt;</code> animations: sunbeams &amp; light motes, drifting clouds, rain, lightning flashes, falling snow, and starry night + glowing moon.</td>
    </tr>
    <tr>
      <td><strong>🔊 Web Audio Ambient Soundscapes</strong></td>
      <td>Pure JavaScript synthesized audio (no MP3s): birds chirping (Clear Day), owl hooting + crickets (Night), icy chimes + wind (Snow), rain &amp; thunder (Storm).</td>
    </tr>
    <tr>
      <td><strong>🗺️ Interactive Weather Map</strong></td>
      <td>Leaflet + OpenStreetMap with clickable city temperature pins and click-anywhere-on-map coordinate weather.</td>
    </tr>
    <tr>
      <td><strong>📈 24h Chart, Timeline &amp; Compare</strong></td>
      <td>HTML5 <code>&lt;canvas&gt;</code> curve chart with hover tooltips, <code>Temp / Rain % / Wind</code> tabs, timeline scrubber slider, and side-by-side <strong>City-vs-City Comparison</strong>.</td>
    </tr>
    <tr>
      <td><strong>📅 7-Day Prediction</strong></td>
      <td>Google-style 7-day forecast with min/max color-gradient temperature range bars and rain probability.</td>
    </tr>
    <tr>
      <td><strong>🧭 SVG Compass &amp; Gauges</strong></td>
      <td>Animated SVG Wind Compass, Humidity &amp; AQI semi-circular meters, and Sunrise/Sunset SVG sun-path arc.</td>
    </tr>
    <tr>
      <td><strong>➕ Live Add City &amp; Favorites</strong></td>
      <td>Search autocomplete, <code>localStorage</code> pinned favorites, dismissible alert banners, and a <strong>+ Add City</strong> modal saved to <code>data/custom_cities.json</code> via PHP.</td>
    </tr>
  </tbody>
</table>

<hr />

<h2 id="-project-structure">📁 Project Structure (Modular MVC)</h2>

<pre>
webcca/
├── .env                            # Local settings (DEFAULT_CITY, WEATHER_UNITS)
├── .env.example                    # Template for .env
├── .gitignore                      # Keeps .env private if using Git
├── index.php                       # Front door (starts the app)
├── config.php                      # Reads settings from .env
├── docs/
│   └── screenshots/                # Live dashboard screenshots used in README
├── data/
│   ├── cities.php                  # Built-in city dataset (coords, timezone, weather)
│   └── custom_cities.json          # Created automatically when adding cities via "+ Add City"
├── models/
│   └── WeatherModel.php            # Pure PHP weather engine (current, 24h, 7-day, alerts)
├── controllers/
│   └── WeatherController.php       # Handles city search, map clicks, and "+ Add City" POST
├── views/
│   └── dashboard.php               # Google-style HTML dashboard &amp; Add City modal
├── assets/
│   ├── css/style.css               # Day/Night glassmorphic themes &amp; responsive layout
│   └── js/
│       ├── animations.js           # Full-screen animated weather canvas
│       ├── charts.js               # 24-hour curve chart + dual-city comparison
│       ├── map.js                  # Interactive Leaflet weather map
│       └── app.js                  # Main UI controller, autocomplete, sound &amp; gauges
└── README.md                       # Project documentation
</pre>

<hr />

<h2 id="-configuration">⚙️ Configuration (<code>.env</code>)</h2>

<p>If <code>.env</code> does not exist yet, copy <code>.env.example</code> to <code>.env</code>:</p>

<pre>
DEFAULT_CITY=Bangalore
WEATHER_UNITS=metric
</pre>

<ul>
  <li><code>DEFAULT_CITY</code> — City loaded when the dashboard first opens (e.g., <code>Bangalore</code>, <code>Delhi</code>, <code>London</code>, <code>Tokyo</code>).</li>
  <li><code>WEATHER_UNITS</code> — <code>metric</code> for Celsius (<code>°C</code>) or <code>imperial</code> for Fahrenheit (<code>°F</code>).</li>
</ul>

<hr />

<h2 id="-how-to-run-live">🚀 How to Run Live</h2>

<h3>Option A: PHP Built-in Server (Fastest)</h3>
<ol>
  <li>Open your terminal inside <code>/home/user/webcca</code>:
    <pre>cd /home/user/webcca
php -S localhost:8000</pre>
  </li>
  <li>Open your browser and visit <code>http://localhost:8000</code>.</li>
  <li>Press <code>Ctrl + C</code> in the terminal to stop the server.</li>
</ol>

<h3>Option B: XAMPP / WAMP / MAMP</h3>
<ol>
  <li>Copy the <code>webcca</code> folder into <code>htdocs</code> (e.g., <code>C:\xampp\htdocs\webcca</code>).</li>
  <li>Start <strong>Apache</strong> from the control panel.</li>
  <li>Visit <code>http://localhost/webcca</code> in your browser.</li>
</ol>

<hr />

<h2 id="-examiner-demo-cheatsheet">🎓 Examiner Demo Cheatsheet</h2>

<details open>
  <summary><strong>Quick things you can demonstrate live in front of an examiner</strong></summary>
  <ul>
    <li><strong>Preview any weather animation &amp; sound:</strong> Click <code>☀️ Sun</code>, <code>⛅ Clouds</code>, <code>🌧️ Rain</code>, <code>⛈️ Storm</code>, <code>❄️ Snow</code>, or <code>🌙 Night</code> in the <strong>Sky</strong> bar, and toggle <code>🔇 Sound</code>.</li>
    <li><strong>Compare two cities:</strong> Select any city in the <strong>⚖️ Compare</strong> dropdown above the 24-hour chart to overlay both temperature curves.</li>
    <li><strong>Add a new city live:</strong> Click <strong>+ Add City</strong> in the top bar, submit the form, and watch PHP save it to <code>data/custom_cities.json</code> and pin it on the map.</li>
    <li><strong>Change default city or unit:</strong> Edit <code>DEFAULT_CITY</code> or <code>WEATHER_UNITS</code> in <code>.env</code> and refresh the page.</li>
  </ul>
</details>
