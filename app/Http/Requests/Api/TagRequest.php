<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TagRequest extends FormRequest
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
            $id = $this->route('tag');

            return [
                'name' => ['sometimes', 'string', 'max:64', Rule::unique('tags', 'name')->ignore($id)],
            ];
        }

        return [
            'name' => ['required', 'string', 'max:64', 'unique:tags,name'],
        ];
    }

    private function isUpdate(): bool
    {
        return $this->isMethod('PUT') || $this->isMethod('PATCH');
    }
}