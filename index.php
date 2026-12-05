<?php
/**
 * index.php
 * ---------------------------------------------------------
 * ENTRY POINT (Front Door):
 * Every visit to the website starts here.
 * It loads the settings and passes control to WeatherController.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/WeatherController.php';

$controller = new WeatherController();
$controller->handleRequest();

