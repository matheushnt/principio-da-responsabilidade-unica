<?php

require __DIR__ . '/vendor/autoload.php';

use App\Order;
use App\OrderProcessorService;

$order = new Order('123e4567-e89b-12d3-a456-426614174000', 79.89);
$orderProcessor = new OrderProcessorService();
$orderProcessor->processOrder($order);
