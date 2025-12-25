<?php

namespace App\Actions\Invoice;

use App\Dtos\InvoiceDto;
use App\Models\Invoice;
use Closure;

class StoreInvoiceAction
{
    public function execute(InvoiceDto $invoiceDto, Closure $next)
    {
        $invoice =Invoice::create([
            'invoice_id' => $invoiceDto->invoiceId,
            'invoice_date' => $invoiceDto->invoiceDate,
            'bank_details' => $invoiceDto->bankDetails,
            'tax' => $invoiceDto->taxPercentage,
            'total' => $invoiceDto->total,
            'bill_to_id' => $invoiceDto->billToId,
            'ship_to_id' => $invoiceDto->shipToId
        ]);

        $invoiceDto->id = $invoice->id ;

        return $next($invoiceDto);
    }
}