<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('role', 'guru')->first();
        if (! $guru) {
            return;
        }

        foreach (Subject::all() as $subject) {
            foreach (['mudah', 'sedang', 'sulit'] as $i => $level) {
                $q = Question::create([
                    'subject_id' => $subject->id,
                    'user_id' => $guru->id,
                    'body' => "Contoh soal {$level} untuk {$subject->name}. Pilih jawaban yang benar.",
                    'difficulty' => $level,
                    'explanation' => 'Pembahasan contoh.',
                ]);
                foreach (['A', 'B', 'C', 'D'] as $k => $label) {
                    $q->options()->create([
                        'label' => $label,
                        'body' => "Pilihan {$label}",
                        'is_correct' => $k === $i,
                    ]);
                }
            }
        }
    }
}
