<?php

namespace App\Dtos;

class InvoiceDto
{
    public function __construct(
        public string $invoiceId,
        public string $invoiceDate,
        public int $billToId,
        public int $shipToId,
        public array $bankDetails,
        public float $taxPercentage,
        public array $items,
        public ?float $total = null,
        public ?int $id = null
    ) {}
}