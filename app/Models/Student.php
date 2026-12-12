<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'email',
        'contact_number',
        'photo_path',

        // Student's assigned College / Academic Department.
        'program',

        // Retained for compatibility with existing legacy records.
        // The Student registration form no longer uses this field.
        'course',

        'year_level',
        'enrollment_status',
        'registration_date',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'registration_date' => 'date',
        ];
    }

    /**
     * Student's assigned schedules.
     */
    public function schedules(): BelongsToMany
    {
        return $this->belongsToMany(
            Schedule::class,
            'schedule_student'
        )->withTimestamps();
    }

    /**
     * Student attendance records.
     */
    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Student guardians.
     */
    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(
            Guardian::class,
            'guardian_student'
        )->withTimestamps();
    }

    /**
     * Student RFID cards.
     */
    public function rfidCards(): HasMany
    {
        return $this->hasMany(RfidCard::class);
    }

    /**
     * Student fingerprint templates.
     */
    public function fingerprintTemplates(): HasMany
    {
        return $this->hasMany(FingerprintTemplate::class);
    }

    /**
     * Get the student's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ])));
    }
}
