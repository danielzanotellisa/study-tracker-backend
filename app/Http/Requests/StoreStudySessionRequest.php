<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreStudySessionRequest extends FormRequest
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
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'started_at' => ['required', 'date'],
            'duration_seconds' => ['required', 'integer', 'min:1', 'max:86400'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
