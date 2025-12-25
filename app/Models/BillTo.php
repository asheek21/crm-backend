<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillTo extends Model
{
    protected $fillable = [
        'name',
        'address_line_1',
        'address_line_2',
        'state',
        'country',
        'pin',
    ];

    /**
     * A BillTo entry can be linked to many invoices.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
