<?php
require_once __DIR__ . '/vendor/autoload.php';

$weatherClient = new WeatherService();
$city = 'London';
$response = $weatherClient->getWeather($city);