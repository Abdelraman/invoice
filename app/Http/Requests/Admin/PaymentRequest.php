<?php

namespace App\Http\Requests\Admin;

use App\Enums\PaymentMethodEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => ['required', Rule::in(array_column(PaymentMethodEnum::cases(), 'value'))],
            'reference_number' => 'nullable|string|max:255',
        ];

        return $rules;

    }//end of rules

}//end of request
