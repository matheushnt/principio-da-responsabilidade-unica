<?php

require __DIR__ . '/vendor/autoload.php';

use App\Order;
use App\InventoryChecker;
use App\OrderCalculator;
use App\PaymentProcessor;
use App\OrderProcessorService;

$order = new Order('123e4567-e89b-12d3-a456-426614174000', 79.89);
$inventoryChecker = new InventoryChecker();
$orderCalculator = new OrderCalculator();
$paymentProcessor = new PaymentProcessor();
$orderProcessorService = new OrderProcessorService(
    $inventoryChecker,
    $orderCalculator,
    $paymentProcessor
);
$orderProcessorService->process($order);
