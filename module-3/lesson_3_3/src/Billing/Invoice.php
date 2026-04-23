<?php
declare(strict_types=1);

namespace App\Billing;

class Invoice {
    public function __construct(
        private string $customerName,
        private float $amount,
        private string $currency = 'USD'
    ) {}

    public function __toString() : string
    {
        return "Name: {$this->customerName} Amount: {$this->amount} {$this->currency}";
    }
}