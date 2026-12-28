<?php

namespace App\Http\Requests\Admin;

use App\Enums\AiErrorType;
use App\Enums\AiFeature;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListAiCallsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'user' => ['bail', 'nullable', 'integer', 'exists:users,id'],
            'feature' => ['bail', 'nullable', 'string', Rule::in(AiFeature::values())],
            // "success", "failed" (any failure) or one type of failure.
            'result' => ['bail', 'nullable', 'string', Rule::in(['success', 'failed', ...AiErrorType::values()])],
        ];
    }

    /** @return array{user: int|null, feature: string|null, result: string|null} */
    public function filters(): array
    {
        return [
            'user' => $this->filled('user') ? $this->integer('user') : null,
            'feature' => $this->validated('feature'),
            'result' => $this->validated('result'),
        ];
    }
}
