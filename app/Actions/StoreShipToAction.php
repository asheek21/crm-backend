<?php

namespace App\Actions;

use App\Models\BillTo;
use App\Models\ShipTo;

class StoreShipToAction
{
    public function execute(array $data):void
    {
        ShipTo::create($data);
    }
}