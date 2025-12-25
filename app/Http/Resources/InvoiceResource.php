<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_id' => $this->invoice_id,
            'bill_to_id' => $this->bill_to_id,
            'customer_name' => $this->whenLoaded('billTo', fn () => $this->billTo->name),
            'bank_details' => $this->bank_details,
            'tax' => $this->tax,
            'date' => $this->invoice_date,
            'total' => $this->total
        ];
    }
}
