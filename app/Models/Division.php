<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = ['name','description'];

    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'division_id');
    }
}
