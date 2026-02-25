@php
    $statusValue = $invoice->status instanceof \App\Enums\InvoiceStatusEnum ? $invoice->status->value : $invoice->status;
@endphp
@if($statusValue == 'pending')
    <span class="badge badge-warning">@lang('invoices.pending')</span>
@elseif($statusValue == 'paid')
    <span class="badge badge-success">@lang('invoices.paid')</span>
@elseif($statusValue == 'partially_paid')
    <span class="badge badge-info">@lang('invoices.partially_paid')</span>
@elseif($statusValue == 'overdue')
    <span class="badge badge-danger">@lang('invoices.overdue')</span>
@elseif($statusValue == 'cancelled')
    <span class="badge badge-secondary">@lang('invoices.cancelled')</span>
@endif
