@php
    $methodValue = $payment->payment_method instanceof \App\Enums\PaymentMethodEnum ? $payment->payment_method->value : $payment->payment_method;
@endphp
@if($methodValue == 'cash')
    <span class="badge badge-primary">@lang('payments.cash')</span>
@elseif($methodValue == 'bank_transfer')
    <span class="badge badge-info">@lang('payments.bank_transfer')</span>
@elseif($methodValue == 'credit_card')
    <span class="badge badge-success">@lang('payments.credit_card')</span>
@endif
