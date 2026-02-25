<?php

namespace App\Http\Requests\Admin;

use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TenantRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            '%name%' => ['required', Rule::unique('tenant_translations', 'name')],
        ];

        if (in_array($this->method(), ['PUT', 'PATCH'])) {

            $tenant = $this->route()->parameter('tenant');

            $rules['%name%'] = [
                'required',
                Rule::unique('tenant_translations', 'name')
                    ->ignore($tenant->id, 'tenant_id')
            ];

        }//end of if

        return RuleFactory::make($rules);

    }//end of rules

}//end of request
