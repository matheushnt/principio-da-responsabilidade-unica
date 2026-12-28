<?php

namespace App;

final readonly class Order
{
    public function __construct(private string $uuid, private float $amount)
    {
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }
}
