<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionSchedule extends Model
{
    use HasFactory;

    protected $table = 'sessions_schedules';

    protected $fillable = [
        'student_id',
        'tutor_id',
        'tutor_availability_id',
        'status',
        'reason',
        'room_code',
        'new_date',
        'new_start_time',
        'new_end_time',
    ];

    /**
     * Get the student that owns the session.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the tutor that owns the session.
     */
    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }

    /**
     * Get the tutor availability for this session.
     */
    public function tutorAvailability(): BelongsTo
    {
        return $this->belongsTo(TutorAvailability::class);
    }

    /**
     * Generate a unique room code for the session.
     */
    public static function generateRoomCode(): string
    {
        do {
            $roomCode = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8));
        } while (self::where('room_code', $roomCode)->exists());

        return $roomCode;
    }
}
