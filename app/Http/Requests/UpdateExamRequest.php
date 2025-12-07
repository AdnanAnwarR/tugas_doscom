<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'deadline' => ['required', 'date'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question' => ['required', 'string'],
            'questions.*.type' => ['required', 'in:multiple_choice,essay'],
            'questions.*.options' => ['nullable'],
            'questions.*.correct_answer' => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'questions.min' => 'At least one question is required.',
        ];
    }
}
