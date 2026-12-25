<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['home', 'category', 'page', 'url'])],
            'reference_id' => ['nullable', 'integer'],
            'url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['integer', 'min:0'],
            'open_in_new_tab' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }
}
