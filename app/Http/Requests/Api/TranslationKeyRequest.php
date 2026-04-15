<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TranslationKeyRequest extends FormRequest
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
            $id = $this->route('translation_key');

            return [
                'key' => ['sometimes', 'string', 'max:255', Rule::unique('translation_keys', 'key')->ignore($id)],
                'description' => ['sometimes', 'nullable', 'string'],
            ];
        }

        return [
            'key' => ['required', 'string', 'max:255', 'unique:translation_keys,key'],
            'description' => ['nullable', 'string'],
        ];
    }

    private function isUpdate(): bool
    {
        return $this->isMethod('PUT') || $this->isMethod('PATCH');
    }
}