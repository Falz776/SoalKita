<?php

namespace Database\Seeders;

use App\Models\AttemptAnswer;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Database\Seeder;

class AttemptSeeder extends Seeder
{
    // Data contoh: sekitar 75% siswa sudah mengerjakan ujian pertama.
    // Akun demo (user@soalkita.test) sengaja dilewati supaya bisa dipakai uji coba.
    public function run(): void
    {
        $exam = Exam::with(['questions.options', 'classrooms.students'])->first();
        if (! $exam) {
            return;
        }

        $students = $exam->classrooms
            ->flatMap(fn ($classroom) => $classroom->students)
            ->unique('id')
            ->reject(fn ($s) => $s->email === 'user@soalkita.test')
            ->shuffle();

        foreach ($students->take((int) round($students->count() * 0.75)) as $student) {
            $skill = mt_rand(35, 95);
            $start = now()->subMinutes(mt_rand(60, 180));

            $attempt = ExamAttempt::create([
                'exam_id' => $exam->id,
                'user_id' => $student->id,
                'started_at' => $start,
                'deadline_at' => $start->copy()->addMinutes($exam->duration_minutes),
            ]);

            foreach ($exam->questions as $question) {
                if (mt_rand(1, 100) > 95) {
                    continue; // sesekali soal tidak dijawab
                }

                $correct = $question->options->firstWhere('is_correct', true);
                $wrong = $question->options->where('is_correct', false)->random();

                AttemptAnswer::create([
                    'exam_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'question_option_id' => (mt_rand(1, 100) <= $skill ? $correct : $wrong)->id,
                ]);
            }

            $attempt->finish();
            $attempt->update(['finished_at' => $start->copy()->addMinutes(mt_rand(15, 55))]);
        }
    }
}
