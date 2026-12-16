<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $programId = $this->route('study_program')?->id;

        return [
            'code' => ['required', 'string', 'max:32', Rule::unique('study_programs', 'code')->ignore($programId)],
            'name' => ['required', 'string', 'max:255'],
            'faculty' => ['required', 'string', 'max:255'],
            'degree' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2', 'S3', 'Profesi'])],
            'accreditation' => ['required', 'string', 'max:64'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:64'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
