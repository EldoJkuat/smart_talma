<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportPriceListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_id' => ['required', 'exists:branches,id'],
            'price_list' => ['required', 'file', 'mimes:xlsx,xls,csv'],
            'sheet_name' => ['nullable', 'string', 'max:100'],
        ];
    }
}
