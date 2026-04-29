<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateStudySessionRequest extends FormRequest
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
            'subject_id' => ['sometimes', 'integer', 'exists:subjects,id'],
            'started_at' => ['sometimes', 'date'],
            'duration_seconds' => ['sometimes', 'integer', 'min:1', 'max:86400'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
