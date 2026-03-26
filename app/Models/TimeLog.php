<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeLog extends Model
{
    protected $fillable = [
        'trainer_id',
        'date',
        'start_time',
        'end_time',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }

    public function getHoursWorkedAttribute(): float
    {
        $startStr = (string) $this->start_time;
        $endStr = (string) $this->end_time;

        // SQLite/Laravel time fields are often returned as "HH:MM:SS".
        // We just need HH:MM here.
        $startMatch = [];
        $endMatch = [];

        if (! preg_match('/^(\d{1,2}):(\d{2})/', $startStr, $startMatch)) {
            return 0.0;
        }
        if (! preg_match('/^(\d{1,2}):(\d{2})/', $endStr, $endMatch)) {
            return 0.0;
        }

        $startMinutes = ((int) $startMatch[1]) * 60 + (int) $startMatch[2];
        $endMinutes = ((int) $endMatch[1]) * 60 + (int) $endMatch[2];

        if ($endMinutes <= $startMinutes) {
            return 0.0;
        }

        return ($endMinutes - $startMinutes) / 60.0;
    }
}
