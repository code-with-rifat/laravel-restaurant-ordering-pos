<?php

/**
 * API Routes Definition for laravel-restaurant-ordering-pos
 */

return [
    'GET /api/v1/health' => ['App\Controllers\ApiController', 'health'],
    'GET /api/v1/restaurant-ordering-pos' => ['App\Controllers\\RestaurantOrderingPosController', 'index'],
    'POST /api/v1/restaurant-ordering-pos' => ['App\Controllers\\RestaurantOrderingPosController', 'store'],
    'GET /api/v1/restaurant-ordering-pos/{id}' => ['App\Controllers\\RestaurantOrderingPosController', 'show'],
    'DELETE /api/v1/restaurant-ordering-pos/{id}' => ['App\Controllers\\RestaurantOrderingPosController', 'destroy']
];