<?php

namespace App\Http\Requests;

use App\Enums\DepartmentEnum;
use App\Enums\LevelEnum;
use App\Enums\SpecializationEnum;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $departmentValues = array_column(DepartmentEnum::cases(), 'value');
        $levelValues = array_column(LevelEnum::cases(), 'value');
        $specializationValues = array_column(SpecializationEnum::cases(), 'value');

        return [
            // Legacy field kept for compatibility with older profile forms.
            'name' => ['nullable', 'string', 'max:255'],
            'username' => [
                'sometimes',
                'nullable',
                'string',
                'min:3',
                'max:50',
                Rule::unique(User::class, 'username')->ignore($this->user()->id),
            ],
            'first_name' => ['nullable', 'string', 'max:255', 'required_without:name'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone' => ['nullable', 'regex:/^\d{1,10}$/'],
            'gender' => ['nullable', Rule::in(['Male', 'Female'])],
            'bio' => ['nullable', 'string', 'max:1000'],
            'student_major' => ['sometimes', 'nullable', Rule::in($departmentValues)],
            'student_level' => ['sometimes', 'nullable', Rule::in($levelValues)],
            'teacher_departments' => ['sometimes', 'array', 'min:1'],
            'teacher_departments.*' => ['string', Rule::in($departmentValues)],
            'teacher_specializations' => ['sometimes', 'array', 'min:1'],
            'teacher_specializations.*' => ['string', Rule::in($specializationValues)],
        ];
    }
}
