<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Query parameters for GET /api/translations (search + pagination).
 */
class IndexTranslationValueRequest extends FormRequest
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
        $maxPerPage = config('translation.pagination.max_per_page', 100);

        return [
            'locale' => ['sometimes', 'string', 'max:16'],
            'locale_id' => ['sometimes', 'integer', 'exists:locales,id'],
            'tag' => ['sometimes', 'string', 'max:64'],
            'tag_id' => ['sometimes', 'integer', 'exists:tags,id'],
            'key' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string', 'max:5000'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:'.$maxPerPage],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('per_page')) {
            $this->merge([
                'per_page' => (int) $this->input('per_page'),
            ]);
        }
        if ($this->has('page')) {
            $this->merge([
                'page' => (int) $this->input('page'),
            ]);
        }
    }
}
