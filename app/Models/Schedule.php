<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        'name',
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

    protected function casts(): array
    {
        return [
            'school_days' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            Student::class,
            'schedule_student'
        )->withTimestamps();
    }
}