<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ExamAttempt extends Model
{
    protected $fillable = [
        'exam_id', 'user_id', 'started_at', 'deadline_at', 'finished_at',
        'correct_count', 'total_questions', 'score',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'deadline_at' => 'datetime',
            'finished_at' => 'datetime',
            'score' => 'float',
        ];
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    public function isFinished(): bool
    {
        return $this->finished_at !== null;
    }

    public function isExpired(): bool
    {
        return now()->gt($this->deadline_at);
    }

    public function remainingSeconds(): int
    {
        return max(0, $this->deadline_at->timestamp - now()->timestamp);
    }

    // Menutup percobaan dan menilai otomatis. Aman dipanggil berulang.
    public function finish(): void
    {
        if ($this->isFinished()) {
            return;
        }

        DB::transaction(function () {
            $total = $this->exam->questions()->count();
            $correct = 0;

            foreach ($this->answers()->with('option')->get() as $answer) {
                $isCorrect = (bool) optional($answer->option)->is_correct;
                $answer->update(['is_correct' => $isCorrect]);
                $correct += $isCorrect ? 1 : 0;
            }

            $this->update([
                'finished_at' => now(),
                'correct_count' => $correct,
                'total_questions' => $total,
                'score' => $total > 0 ? round($correct / $total * 100, 2) : 0,
            ]);
        });
    }
}
