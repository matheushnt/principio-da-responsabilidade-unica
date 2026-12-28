<?php

namespace App;

final readonly class OrderProcessorService
{
    public function __construct(
        private InventoryChecker $inventoryChecker,
        private OrderCalculator $orderCalculator,
        private PaymentProcessor $paymentProcessor
    )
    {
    }

    public function process(Order $order): void
    {
        $this->inventoryChecker->check($order);
        $this->orderCalculator->calculate($order);
        $this->paymentProcessor->process($order);
    }
}
