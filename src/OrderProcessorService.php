<?php

namespace App;

class OrderProcessorService
{
    public function processOrder(Order $order): void
    {
        $this->checkInventory($order);
        $this->calculateTotal($order);
        $this->processPayment($order);
    }
    
    private function checkInventory(Order $order): void
    {
        // Lógica para verificar o inventário do pedido
    }

    private function calculateTotal(Order $order): void
    {
        // Lógica para calcular o total do pedido
    }

    private function processPayment(Order $order): void
    {
        // Lógica para processar o pagamento do pedido
    }
}
