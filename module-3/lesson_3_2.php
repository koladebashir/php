<?php
declare(strict_types=1);

interface Billable {
    public function charge(float $amount) : bool;
    public function getBalance() : float;
}

trait HasDiscount {
    public function applyDiscount(float $amount, float $percent) : float {
        return $amount * (1 - $percent);
    }
}

class CreditCardCustomer implements Billable {
    use HasDiscount;

    private float $balance = 100.0;

    public function charge(float $amount) : bool {
        if (($this->balance - $amount) < 0) {
            return false;
        }
        
        $this->balance -= $amount;
        return true;
    }

    public function getBalance() : float {
        return $this->balance;
    }
}

class InvoiceCustomer implements Billable {
    use HasDiscount;

    private array $invoices = [];

    public function charge(float $amount) : bool {
        array_push($this->invoices, $amount);
        return true;
    }

    public function getBalance() : float {
        return array_reduce(
            $this->invoices,
            function(float $carry, float $item) : float {
                return $carry + $item;
            },
            0);
    }
}



function processPayment(Billable $customer, float $amount) : void {
    echo 'processing transaction...' . PHP_EOL;
    $result = $customer->charge($amount);
    echo $result ? 'transaction successful' . PHP_EOL : 'transaction failed' . PHP_EOL;
}

$customer0 = new CreditCardCustomer();
$customer1 = new InvoiceCustomer();

processPayment($customer0, 350);
processPayment($customer1, 10200);
processPayment($customer0, 34.6);
processPayment($customer1, $customer1->applyDiscount(350.1, 0.4));