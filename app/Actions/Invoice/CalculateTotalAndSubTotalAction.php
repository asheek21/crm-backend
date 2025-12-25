<?php

namespace App\Actions\Invoice;

use App\Dtos\InvoiceDto;
use Closure;

class CalculateTotalAndSubTotalAction
{
    public function execute(InvoiceDto $invoiceDto, Closure $next)
    {
        $invoiceDto->items = $this->setItemSubTotal($invoiceDto);

        $invoiceDto->total = $this->calculateTotal($invoiceDto);

        return $next($invoiceDto);
    }

    public function calculateTotal(InvoiceDto $invoiceDto): float
    {
        $items = $invoiceDto->items;
        
        $totalBeforeTax = array_reduce($items, function ($carry, $item) {
            return $carry + $item['amount'];
        },0);

        $totalAfterTax = ($totalBeforeTax * $invoiceDto->taxPercentage) / 100;

        return round($totalAfterTax, 2) ;
    }

    public function setItemSubTotal(InvoiceDto $invoiceDto): array
    {
        $items = $invoiceDto->items;

        foreach ($items as &$item) {
            $item['subTotal'] = round($item['rate'] * $item['quantity'], 2);
        }

        return $items;
    }
}