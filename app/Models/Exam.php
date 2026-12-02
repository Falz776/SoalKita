<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'description', 'duration_minutes',
        'starts_at', 'ends_at', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'exam_question');
    }

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'exam_classroom');
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function getTimeStatusAttribute(): string
    {
        $now = now();

        if ($now->lt($this->starts_at)) {
            return 'Belum mulai';
        }

        return $now->gt($this->ends_at) ? 'Selesai' : 'Berlangsung';
    }
}
