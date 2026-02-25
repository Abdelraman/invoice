<?php

namespace App\Http\Requests\Api;

use App\Enums\InvoiceStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListInvoicesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'status' => ['nullable', Rule::in(array_column(InvoiceStatusEnum::cases(), 'value'))],
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after:from_date',
        ];
    }
}
