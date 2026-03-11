<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->user_id;

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $studentId,
            'phone' => 'nullable|string|max:20',
            'class_id' => 'nullable|exists:classes,id',
            'branch_id' => 'nullable|exists:branches,id',
            'national_id' => 'nullable|string|max:50',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'blood_group' => 'nullable|string|max:10',
            'address' => 'nullable|string',
            'admission_date' => 'nullable|date',
            'previous_school' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive,graduated,transferred',
        ];

        if (!$this->route('student')) {
            $rules['password'] = 'nullable|string|min:8';
        }

        return $rules;
    }
}
