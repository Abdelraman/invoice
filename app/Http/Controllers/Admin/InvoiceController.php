<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\InvoiceDTO;
use App\DTOs\PaymentDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InvoiceRequest;
use App\Http\Requests\Admin\PaymentRequest;
use App\Models\Contract;
use App\Models\Invoice;
use App\Services\Invoice\InvoiceService;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;

class InvoiceController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('permission:read_invoices', only: ['index']),
        ];

    }// end of middleware

    public function index()
    {
        $contracts = Contract::query()
            ->with(['tenant.translations'])
            ->get();

        return view('admin.invoices.index', compact('contracts'));

    }// end of index

    public function data()
    {
        $invoices = Invoice::query()
            ->with(['contract.tenant.translations'])
            ->whenContractId(request()->contract_id)
            ->whenStatus(request()->status);

        return DataTables::of($invoices)
            ->addColumn('contract', function (Invoice $invoice) {
                return $invoice->contract->tenant->name ?? '-';
            })
            ->editColumn('subtotal', function (Invoice $invoice) {
                return number_format($invoice->subtotal, 2);
            })
            ->editColumn('tax_amount', function (Invoice $invoice) {
                return number_format($invoice->tax_amount, 2);
            })
            ->editColumn('total', function (Invoice $invoice) {
                return number_format($invoice->total, 2);
            })
            ->editColumn('due_date', function (Invoice $invoice) {
                return $invoice->due_date->format('Y-m-d');
            })
            ->editColumn('paid_at', function (Invoice $invoice) {
                return $invoice->paid_at ? $invoice->paid_at->format('Y-m-d H:i') : '-';
            })
            ->addColumn('status', function (Invoice $invoice) {
                return view('admin.invoices.data_table.status', compact('invoice'));
            })
            ->editColumn('created_at', function (Invoice $invoice) {
                return $invoice->created_at->format('Y-m-d');
            })
            ->rawColumns(['status'])
            ->toJson();

    }// end of data

    public function store(InvoiceRequest $request, InvoiceService $invoiceService)
    {
        $contract = Contract::findOrFail($request->contract_id);
        Gate::authorize('create', [Invoice::class, $contract]);

        $dto = InvoiceDTO::fromRequest($request);
        $invoice = $invoiceService->storeInvoice($dto);

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Invoice created successfully');

    }// end of store

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        $invoice->load(['contract.tenant', 'payments']);

        return view('admin.invoices.show', compact('invoice'));

    }// end of show

    public function recordPayment(PaymentRequest $request, InvoiceService $invoiceService)
    {
        $invoice = Invoice::findOrFail($request->invoice_id);
        $this->authorize('recordPayment', $invoice);

        $dto = PaymentDTO::fromRequest($request);
        $payment = $invoiceService->storePayment($dto);

        return redirect()->back()
            ->with('success', 'Payment recorded successfully');

    }// end of recordPayment

}//end of controller
