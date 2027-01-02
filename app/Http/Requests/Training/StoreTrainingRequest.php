<?php

namespace App\Http\Requests\Training;

use App\Rules\NoAiInstruction;
use App\Rules\NoInsult;
use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'scenario_id' => ['bail', 'required', 'integer'],
            'answer' => ['bail', 'required', 'string', 'min:10', 'max:500', new NoAiInstruction, new NoInsult],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['answer' => 'réponse', 'scenario_id' => 'exercice', 'skill' => 'compétence'];
    }
}
