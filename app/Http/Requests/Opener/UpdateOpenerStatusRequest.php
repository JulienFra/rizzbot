<?php

namespace App\Http\Requests\Opener;

use App\Enums\OpenerStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOpenerStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ownership is checked before validation: someone else's opener is a 404.
        abort_unless($this->user()?->can('update', $this->route('opener')) === true, 404);

        return true;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return ['status' => ['bail', 'required', 'string', Rule::in(OpenerStatus::values())]];
    }
}
