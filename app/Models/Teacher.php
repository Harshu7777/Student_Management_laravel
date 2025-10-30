<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['name', 'description'];

    // Classes where teacher is the single teacher (not subject-based)
    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    // subject-wise assignments
    public function subjectAssignments()
    {
        return $this->hasManyThrough(
            Subject::class,
            \App\Models\ClassSubjectTeacher::class,
            'teacher_id',
            'id',
            'id',
            'subject_id'
        );
    }
}
