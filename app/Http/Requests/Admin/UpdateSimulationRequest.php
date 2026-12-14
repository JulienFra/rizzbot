<?php

namespace App\Http\Requests\Admin;

use App\Enums\AiErrorType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSimulationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'simulation' => ['bail', 'required', 'string', Rule::in(['none', ...AiErrorType::values()])],
        ];
    }
}
