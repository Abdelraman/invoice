<?php

namespace App\Http\Requests\Admin;

use App\Enums\ContractStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContractRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'tenant_id' => 'required|exists:tenants,id',
            'unit_name' => 'required|string|max:255',
            'customer_name' => 'required|string|max:255',
            'rent_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => ['required', Rule::in(array_column(ContractStatusEnum::cases(), 'value'))],
        ];

        return $rules;

    }//end of rules

}//end of request
