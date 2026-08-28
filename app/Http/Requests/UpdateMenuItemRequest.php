<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('put') ? 'required' : 'sometimes';

        return [
            'category_id' => [$required, 'integer', 'exists:categories,id'],
            'branch_id' => ['sometimes', 'nullable', 'integer', 'exists:branches,id'],
            'name' => [$required, 'string', 'max:150'],
            'slug' => [$required, 'string', 'max:170', 'alpha_dash', Rule::unique('menu_items')->ignore($this->route('menu_item'))],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'price' => [$required, 'numeric', 'min:0', 'decimal:0,2'],
            'is_available' => ['sometimes', 'boolean'],
            'image_url' => ['sometimes', 'nullable', 'url', 'max:2048'],
        ];
    }
}
