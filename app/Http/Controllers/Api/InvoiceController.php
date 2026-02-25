<?php

namespace App\Http\Controllers\Api;

use App\DTOs\InvoiceDTO;
use App\DTOs\PaymentDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CreateInvoiceRequest;
use App\Http\Requests\Api\CreatePaymentRequest;
use App\Http\Requests\Api\ListInvoicesRequest;
use App\Http\Resources\InvoiceListResource;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\PaymentResource;
use App\Models\Contract;
use App\Models\Invoice;
use App\Services\Invoice\InvoiceService;
use Illuminate\Support\Facades\Gate;

class InvoiceController extends Controller
{
    public function store(Contract $contract, CreateInvoiceRequest $request, InvoiceService $service)
    {
        Gate::authorize('create', [Invoice::class, $contract]);

        $dto = InvoiceDTO::fromApiRequest($request, $contract->id);

        $invoice = $service->storeInvoice($dto);

        $invoice->load(['contract']);

        return response()->api(new InvoiceResource($invoice), 0, 'Invoice created successfully');
    }

    public function index(Contract $contract, ListInvoicesRequest $request, InvoiceService $service)
    {
        Gate::authorize('create', [Invoice::class, $contract]);

        $filters = [
            'status' => $request->validated()['status'] ?? null,
            'from_date' => $request->validated()['from_date'] ?? null,
            'to_date' => $request->validated()['to_date'] ?? null,
        ];

        $invoices = $service->getInvoicesByContract($contract->id, $filters);

        return response()->api(InvoiceListResource::collection($invoices));
    }

    public function show(Invoice $invoice)
    {
        Gate::authorize('view', $invoice);

        $invoice->load(['contract', 'payments']);

        return response()->api(new InvoiceResource($invoice));
    }

    public function storePayment(Invoice $invoice, CreatePaymentRequest $request, InvoiceService $service)
    {
        Gate::authorize('recordPayment', $invoice);

        $dto = PaymentDTO::fromApiRequest($request, $invoice->id);
        $payment = $service->storePayment($dto);
        $payment->load(['invoice']);

        return response()->api(new PaymentResource($payment), 0, 'Payment recorded successfully');

    }//end of storePayment

}//end of controller
