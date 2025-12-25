<?php

namespace App\Http\Controllers;

use App\Actions\StoreBillToAction;
use App\Http\Requests\BillToRequest;
use App\Http\Resources\BillToResource;
use App\Http\Resources\BillToResourceCollection;
use App\Models\BillTo;
use Illuminate\Http\Request;

class BillToController extends Controller
{
    public function index(Request $request)
    {
        $billTo = BillTo::paginate(10, ['*'], 'page', $request->page);
       
        return successResponse(new BillToResourceCollection($billTo));
    }

    public function store(BillToRequest $request, StoreBillToAction $storeBillToAction)
    {
        $storeBillToAction->execute($request->validated());

        return successResponse(true);
    }

    /**
     * Display the specified resource.
     */
    public function show(BillTo $billTo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BillTo $billTo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BillTo $billTo)
    {
        //
    }
}
