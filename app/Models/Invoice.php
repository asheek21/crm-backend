<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'bill_to_id',
        'ship_to_id',
        'invoice_id',
        'bank_details',
        'tax',
        'total',
        'invoice_date'
    ];

    protected $casts = [
        'bank_details' => 'array',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'invoice_date' => 'date',
    ];

    /**
     * Invoice belongs to BillTo.
     */
    public function billTo()
    {
        return $this->belongsTo(BillTo::class);
    }

    /**
     * Invoice belongs to ShipTo.
     */
    public function shipTo()
    {
        return $this->belongsTo(ShipTo::class);
    }

    /**
     * Invoice has many items.
     */
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
