<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Billing/Invoice.php';
require_once __DIR__ . '/src/Formatting/InvoiceFormatter.php';

use App\Billing\Invoice;
use App\Formatting\InvoiceFormatter;

$invoice = new Invoice('Rochester', 212.13);
$formatter = new InvoiceFormatter();
$formatter->formatLine($invoice);