<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RfidCard extends Model
{
    protected $fillable = [
        'student_id',
        'uid',
        'status',
        'registered_at',
        'deactivated_at',
        'student_archive_deactivated',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
            'deactivated_at' => 'datetime',
            'student_archive_deactivated' => 'boolean',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
