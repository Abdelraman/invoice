<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Yajra\DataTables\DataTables;

class PaymentController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('permission:read_payments', only: ['index']),
        ];

    }// end of middleware

    public function index()
    {
        $invoices = Invoice::query()
            ->with(['contract.tenant.translations'])
            ->get();

        return view('admin.payments.index', compact('invoices'));

    }// end of index

    public function data()
    {
        $payments = Payment::query()
            ->with(['invoice.contract.tenant.translations'])
            ->whenInvoiceId(request()->invoice_id)
            ->whenPaymentMethod(request()->payment_method);

        return DataTables::of($payments)
            ->addColumn('invoice', function (Payment $payment) {
                return $payment->invoice->invoice_number ?? '-';
            })
            ->editColumn('amount', function (Payment $payment) {
                return number_format($payment->amount, 2);
            })
            ->addColumn('payment_method', function (Payment $payment) {
                return view('admin.payments.data_table.payment_method', compact('payment'));
            })
            ->editColumn('paid_at', function (Payment $payment) {
                return $payment->paid_at->format('Y-m-d H:i');
            })
            ->editColumn('created_at', function (Payment $payment) {
                return $payment->created_at->format('Y-m-d');
            })
            ->rawColumns(['payment_method'])
            ->toJson();

    }// end of data

}//end of controller
