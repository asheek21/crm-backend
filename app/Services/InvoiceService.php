<?php

namespace App\Services;

use App\Actions\Invoice\CalculateTotalAndSubTotalAction;
use App\Actions\Invoice\StoreInvoiceAction;
use App\Actions\Invoice\StoreInvoiceItemAction;
use App\Dtos\InvoiceDto;
use App\Http\Resources\BillToResource;
use App\Http\Resources\BillToResourceCollection;
use App\Http\Resources\ShipToResource;
use App\Models\BillTo;
use App\Models\ShipTo;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Pipeline;

class InvoiceService
{
    public function getDetails(): array
    {
        $bankDetails = [
            'bankName' => 'Abu Dhabi Commercial Bank PJSC',
            'accountTitle' => "SAJIDALI ANAPPURAM",
            'accountNumber' => '12142379910001',
            'iban' => 'AE370030012142379910001',
            'currency' => 'AED',
            'branch' => "BUSINESS BAY BRANCH",
            "swiftCode" => "ADCBAEAA"
        ];

        return [
            'billTo' => BillToResource::collection(BillTo::all()),
            'shipTo' => ShipToResource::collection(ShipTo::all()),
            'bankDetails' => $bankDetails
        ];
    }

    public function createInvoice(array $data): bool
    {
        $invoiceDto = new InvoiceDto(
            $data['invoiceId'],
            $data['invoiceDate'],
            $data['billTo'],
            $data['shipTo'],
            $data['bankDetails'],
            $data['taxPercentage'],
            $data['items']
        );
        
        return Pipeline::send($invoiceDto)
        ->withinTransaction()
        ->through([
            CalculateTotalAndSubTotalAction::class,
            StoreInvoiceAction::class,
            StoreInvoiceItemAction::class
        ])->via('execute')
        ->then(function($invoiceDto) {
            return true;
        });
    }
}