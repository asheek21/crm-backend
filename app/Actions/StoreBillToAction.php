<?php

namespace App\Actions;

use App\Models\BillTo;

class StoreBillToAction
{
    public function execute(array $data):void
    {
        BillTo::create($data);
    }
}