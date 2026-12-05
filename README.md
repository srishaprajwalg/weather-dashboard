# 🌤️ My Simple Weather Dashboard

A basic, beginner-friendly Weather Dashboard built with **HTML, CSS, JavaScript, and PHP** using a **Modular MVC (Model–View–Controller)** structure.

It is designed to be simple to understand and super easy to edit in front of an examiner!

---

## 📁 Project Structure (Modular / MVC Style)

Each part of the app has its own small file so you always know where to look:

```text
webcca/
├── .env                            # Paste your Weather API key here!
├── .env.example                    # Template for .env
├── .gitignore                      # Keeps .env private if you use Git
├── index.php                       # Front door (starts the app)
├── config.php                      # Reads settings from .env
├── models/
│   └── WeatherModel.php            # Model: Talks to the Weather API
├── controllers/
│   └── WeatherController.php       # Controller: Connects Model & View
├── views/
│   └── dashboard.php               # View: The HTML page you see
├── assets/
│   ├── css/
│   │   └── style.css               # Colors, fonts, and layout
│   └── js/
│       └── app.js                  # Search button & live updates
└── README.md                       # Instructions (this file)
```

### Why is it organized like this?
- **Want to change the API key, default city, or °C/°F?** → Edit `.env`.
- **Want to change colors or fonts?** → Edit `assets/css/style.css`.
- **Want to add or remove boxes on the screen?** → Edit `views/dashboard.php`.
- **Want to change how the API data is fetched?** → Edit `models/WeatherModel.php`.

---

## 🔑 Step 1: Add Your Weather API Key

1. Go to [https://openweathermap.org/api](https://openweathermap.org/api) and sign up for a free account.
2. Copy your **API Key** from your OpenWeatherMap dashboard (under **My API keys**).
3. Open `.env` and replace `YOUR_API_KEY_HERE` with your key:

```env
WEATHER_API_KEY=paste_your_api_key_here
```

> **Note:** Until you paste a real API key, the dashboard automatically runs in **Demo Mode** with sample weather so you can still test everything right away!

---

## 🚀 Step 2: How to Run the Dashboard Live

### Option A: Using PHP Built-in Server (Fastest & Easiest)
Make sure PHP is installed (`php -v` in terminal), then run:

1. Open your terminal / command prompt inside the project folder (`/home/user/webcca`):
   ```bash
   cd /home/user/webcca
   php -S localhost:8000
   ```
2. Open your web browser (Chrome, Firefox, Edge) and visit:
   ```text
   http://localhost:8000
   ```
3. To stop the server later, press `Ctrl + C` in the terminal.

### Option B: Using XAMPP / WAMP / MAMP (Windows / Mac)
1. Copy the `webcca` folder into your `htdocs` folder (for example: `C:\xampp\htdocs\webcca`).
2. Open the **XAMPP Control Panel** and click **Start** next to **Apache**.
3. Open your browser and visit:
   ```text
   http://localhost/webcca
   ```

---

## 🎓 Quick Examiner Demo Cheatsheet

If an examiner asks you to make a quick change on the spot:
- **Change default city:** Open `.env` and change `DEFAULT_CITY=London` to `DEFAULT_CITY=Delhi` (or any city).
- **Switch Celsius (°C) to Fahrenheit (°F):** Open `.env` and change `WEATHER_UNITS=metric` to `WEATHER_UNITS=imperial`.
- **Change background color:** Open `assets/css/style.css` and edit the `background` line inside `body { ... }`.
- **Add a new quick-city button:** Open `views/dashboard.php` and copy one `<button type="button" class="city-chip" data-city="...">...</button>` line.

