<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'course',
        'year_level',
        'section',
        'email',
        'contact_number',
        'photo_path',
        'enrollment_status',
        'registration_date',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'registration_date' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Guardian Relationship
    |--------------------------------------------------------------------------
    */

    public function guardians()
    {
        return $this->belongsToMany(
            Guardian::class,
            'student_guardian',
            'student_id',
            'guardian_id'
        )
        ->withPivot([
            'relationship',
            'is_primary',
        ])
        ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | RFID Relationship
    |--------------------------------------------------------------------------
    */

    public function rfidCards()
    {
        return $this->hasMany(RfidCard::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Fingerprint Relationship
    |--------------------------------------------------------------------------
    */

    public function fingerprintTemplates()
    {
        return $this->hasMany(FingerprintTemplate::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Attendance Relationship
    |--------------------------------------------------------------------------
    */

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Approved Absences Relationship
    |--------------------------------------------------------------------------
    */

    public function approvedAbsences()
    {
        return $this->hasMany(ApprovedAbsence::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Attendance Logs Relationship
    |--------------------------------------------------------------------------
    */

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Full Name Accessor
    |--------------------------------------------------------------------------
    */

    public function getFullNameAttribute(): string
    {
        return trim(
            $this->first_name . ' ' .
            ($this->middle_name ? $this->middle_name . ' ' : '') .
            $this->last_name
        );
    }
}
