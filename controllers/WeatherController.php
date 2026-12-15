<?php
/**
 * controllers/WeatherController.php
 * ---------------------------------------------------------
 * CONTROLLER (Brain / Middleman):
 * Handles city searches, map coordinate clicks (?lat=&lon=),
 * JSON API responses (?action=fetch), and HTML rendering.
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
     * Route the incoming request to JSON or HTML view.
     */
    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'page';
        $city   = $_GET['city'] ?? DEFAULT_CITY;

        if (isset($_GET['lat'], $_GET['lon']) && is_numeric($_GET['lat']) && is_numeric($_GET['lon'])) {
            $weather = $this->model->getWeatherByCoords((float) $_GET['lat'], (float) $_GET['lon']);
        } else {
            $weather = $this->model->getWeatherByCity($city);
        }

        if ($action === 'fetch') {
            header('Content-Type: application/json');
            echo json_encode($weather);
            return;
        }

        $mapCities = $this->model->getMapCities();
        $this->renderView($weather, $city, $mapCities);
    }

    /**
     * Load the Google-style dashboard view.
     */
    private function renderView(array $weather, string $searchedCity, array $mapCities): void
    {
        require __DIR__ . '/../views/dashboard.php';
    }
}
