<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Http\Resources\InvoiceResourceCollection;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::query()
        ->with('billTo:id, name')
        ->paginate(10, ['*'], 'page', $request->page);
       
        return successResponse(new InvoiceResourceCollection($invoices));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InvoiceRequest $request, InvoiceService $service)
    {
        $service->createInvoice($request->validated());

        return successResponse('created', 201);
    }

    public function create(InvoiceService $service)
    {
        return successResponse($service->getDetails());
    }
}
