<?php

namespace App\Http\Requests\Api;

use App\Enums\PaymentMethodEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'amount' => 'required|numeric|min:0',
            'payment_method' => ['required', Rule::in(array_column(PaymentMethodEnum::cases(), 'value'))],
            'reference_number' => 'nullable|string|max:255',
        ];
    }
}
