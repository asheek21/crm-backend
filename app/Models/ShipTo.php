<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipTo extends Model
{
     protected $fillable = [
        'name',
        'address_line_1',
        'address_line_2',
        'ctr',
        'boe',
        'state',
        'country',
        'pin',
    ];

    /**
     * A ShipTo entry can be linked to many invoices.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
