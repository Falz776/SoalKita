<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'academic_year', 'description'];

    public function students()
    {
        return $this->belongsToMany(User::class, 'classroom_user')->withTimestamps();
    }
}
