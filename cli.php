<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\\RestaurantOrderingPosController;

echo "========================================\n";
echo " Laravel Restaurant QR Menu & Kitchen POS CLI Engine\n";
echo "========================================\n\n";

$controller = new RestaurantOrderingPosController();
$status = $controller->status();

echo "Service: " . $status['service'] . "\n";
echo "Version: " . $status['version'] . "\n";
echo "Status:  " . $status['status'] . "\n\n";
echo "System Ready.\n";