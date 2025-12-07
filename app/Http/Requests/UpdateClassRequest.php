<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'teacher_id' => ['sometimes', 'exists:users,id'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->teacher_id) {
                $user = \App\Models\User::find($this->teacher_id);
                if ($user && $user->role !== 'teacher') {
                    $validator->errors()->add('teacher_id', 'The selected user must be a teacher.');
                }
            }
        });
    }
}
