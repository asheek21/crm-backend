<?php

namespace App\Http\Controllers;

use App\Actions\StoreShipToAction;
use App\Http\Requests\ShipToRequest;
use App\Http\Resources\ShipToResourceCollection;
use App\Models\ShipTo;
use Illuminate\Http\Request;

class ShipToController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $shipTo = ShipTo::paginate(10, ['*'], 'page', $request->page);
       
        return successResponse(new ShipToResourceCollection($shipTo));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ShipToRequest $request, StoreShipToAction $storeShipToAction)
    {
        $storeShipToAction->execute($request->validated());

        return successResponse(true);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
