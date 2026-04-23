<?php
declare(strict_types=1);

namespace App\Formatting;
use App\Billing\Invoice;

class InvoiceFormatter {
    public function formatLine(Invoice $invoice) {
        $line = (string) $invoice;
        echo $line . PHP_EOL;
    }
}