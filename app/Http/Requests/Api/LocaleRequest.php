<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LocaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if ($this->isUpdate()) {
            $id = $this->route('locale');

            return [
                'code' => ['sometimes', 'string', 'max:16', Rule::unique('locales', 'code')->ignore($id)],
                'name' => ['sometimes', 'nullable', 'string', 'max:255'],
                'is_active' => ['sometimes', 'boolean'],
            ];
        }

        return [
            'code' => ['required', 'string', 'max:16', 'unique:locales,code'],
            'name' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    private function isUpdate(): bool
    {
        return $this->isMethod('PUT') || $this->isMethod('PATCH');
    }
}