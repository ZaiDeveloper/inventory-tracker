<?php

namespace App\Http\Requests;

use App\Rules\ExcelHeaderRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:2048',
                new ExcelHeaderRule(),
            ],
        ];
    }
}
