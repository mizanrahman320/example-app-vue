<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('product'); // from route model binding
        return [
            'sku' => ['required','string','max:50', Rule::unique('products','sku')->ignore($id)],
            'name' => ['required','string','max:200'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'stock' => ['required','integer','min:0'],
            'is_active' => ['boolean'],
        ];
    }
}
