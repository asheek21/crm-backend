<?php

namespace App\Actions\Invoice;

use App\Dtos\InvoiceDto;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Closure;

class StoreInvoiceItemAction
{
    public function execute(InvoiceDto $invoiceDto, Closure $next)
    {
        $invoice = Invoice::find($invoiceDto->id);

        /** @var InvoiceItem $item */
        foreach ($invoiceDto->items as $item) {
            info("item",[$item]);
            $invoice->items()->create([
                'quantity' => $item['quantity'],
                'rate' => $item['rate'],
                'item' => $item['item'],
                'amount' => $item['amount'],
                'sub_total' => $item['subTotal']
            ]);
        }

        return $next($invoiceDto);
    }
}