<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TranslationValueRequest extends FormRequest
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
            return [
                'value' => ['required', 'string'],
            ];
        }

        return [
            'locale_id' => ['required', 'integer', 'exists:locales,id'],
            'translation_key_id' => [
                'required',
                'integer',
                'exists:translation_keys,id',
                Rule::unique('translations', 'translation_key_id')->where(
                    fn ($query) => $query->where('locale_id', (int) $this->input('locale_id'))
                ),
            ],
            'value' => ['required', 'string'],
        ];
    }

    private function isUpdate(): bool
    {
        return $this->isMethod('PUT') || $this->isMethod('PATCH');
    }
}