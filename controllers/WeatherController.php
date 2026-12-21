<?php
/**
 * controllers/WeatherController.php
 * ---------------------------------------------------------
 * CONTROLLER (Brain / Middleman):
 * Handles city searches, map clicks (?lat=&lon=),
 * saving custom cities (?action=add_city), and HTML rendering.
 */

require_once __DIR__ . '/../models/WeatherModel.php';

class WeatherController
{
    private WeatherModel $model;

    public function __construct()
    {
        $this->model = new WeatherModel();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'page';
        $city   = $_GET['city'] ?? DEFAULT_CITY;

        if ($action === 'add_city' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $raw = file_get_contents('php://input');
            $payload = json_decode((string) $raw, true);
            if (!is_array($payload)) {
                $payload = $_POST;
            }

            $result = $this->model->saveCustomCity($payload);
            if ($result['success'] ?? false) {
                $result['map_cities'] = $this->model->getMapCities();
            }

            header('Content-Type: application/json');
            echo json_encode($result);
            return;
        }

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

    private function renderView(array $weather, string $searchedCity, array $mapCities): void
    {
        require __DIR__ . '/../views/dashboard.php';
    }
}
