<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        /*
         * Automatically generated from the selected subject.
         */
        'name',

        // Degree Program, e.g. BS Information Technology.
        'program',

        // Subject / Course, e.g. IT10 or GE11.
        'course',

        'year_level',
        'section',
        'classroom',

        'school_start_time',
        'attendance_start_time',
        'late_threshold',
        'attendance_cutoff',
        'time_out_time',

        'school_days',

        'academic_year',
        'semester',
        'class_end_month',

        'is_active',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'school_days' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Schedule attendance records.
     */
    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Students assigned to this schedule.
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            Student::class,
            'schedule_student'
        )->withTimestamps();
    }
}
