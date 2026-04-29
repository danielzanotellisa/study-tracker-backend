<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'title' => ['sometimes', 'string', 'max:255'],
            'target_value' => ['sometimes', 'integer', 'min:1'],
            'current_value' => ['sometimes', 'integer', 'min:0'],
            'target_date' => ['nullable', 'date'],
        ];
    }
}
