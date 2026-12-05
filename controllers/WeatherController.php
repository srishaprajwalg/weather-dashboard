<?php
/**
 * controllers/WeatherController.php
 * ---------------------------------------------------------
 * CONTROLLER (Brain / Middleman):
 * 1. Reads what the user asked for (the city name).
 * 2. Asks WeatherModel to get the weather.
 * 3. Sends the answer either as JSON (for JavaScript)
 *    or shows the HTML page (views/dashboard.php).
 */

require_once __DIR__ . '/../models/WeatherModel.php';

class WeatherController
{
    private WeatherModel $model;

    public function __construct()
    {
        $this->model = new WeatherModel();
    }

    /**
     * Decide whether to return JSON data or show the HTML page.
     */
    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'page';
        $city   = $_GET['city'] ?? DEFAULT_CITY;

        $weather = $this->model->getWeatherByCity($city);

        // If JavaScript asked for data (?action=fetch), reply with JSON
        if ($action === 'fetch') {
            header('Content-Type: application/json');
            echo json_encode($weather);
            return;
        }

        // Otherwise, show the HTML dashboard page
        $this->renderView($weather, $city);
    }

    /**
     * Load the HTML view file and pass variables to it.
     */
    private function renderView(array $weather, string $searchedCity): void
    {
        require __DIR__ . '/../views/dashboard.php';
    }
}

