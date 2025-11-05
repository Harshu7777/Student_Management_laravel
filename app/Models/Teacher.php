<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{

    use HasFactory;
    protected $fillable = ['name', 'description'];

    // Classes where teacher is the single teacher (not subject-based)
    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

}
