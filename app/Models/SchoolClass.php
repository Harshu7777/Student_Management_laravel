<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\ClassSubjectTeacher;
use App\Models\Division;
use App\Models\Subject;
use App\Models\Teacher;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class SchoolClass extends Model
{
    use HasFactory;
    protected $table = 'classes';

    protected $fillable = [
        'name', 'division_id', 'is_subject_based', 'teacher_id', 'description'
    ];

    protected $casts = [
        'is_subject_based' => 'boolean',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    // subjects through pivot with teacher assignment
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subject_teacher', 'class_id', 'subject_id')
                    ->withPivot('teacher_id')
                    ->withTimestamps();
    }

    public function subjectAssignments()
    {
        return $this->hasMany(ClassSubjectTeacher::class, 'class_id');
    }
}
