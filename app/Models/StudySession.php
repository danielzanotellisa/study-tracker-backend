<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class StudySession extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'subject_id',
        'started_at',
        'duration_seconds',
        'notes',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'started_at' => 'datetime',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'duration_hours',
        'duration_minutes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function getDurationHoursAttribute(): float
    {
        return round(((int) $this->duration_seconds) / 3600, 2);
    }

    public function getDurationMinutesAttribute(): int
    {
        return (int) floor(((int) $this->duration_seconds) / 60);
    }
}
