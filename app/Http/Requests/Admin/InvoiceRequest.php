<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'contract_id' => 'required|exists:contracts,id',
            'due_date' => 'required|date',
        ];

        return $rules;

    }//end of rules

}//end of request
