<?php

namespace Tests\Concerns;

use App\Models\Classroom;
use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Database\Seeders\QuestionSeeder;
use Database\Seeders\SubjectSeeder;

trait BuildsExam
{
    // Membuat guru, siswa, kelas, dan ujian terbit dengan beberapa soal.
    protected function makeExam(int $questions = 4): array
    {
        $guru = User::factory()->create(['role' => 'guru']);
        $student = User::factory()->create(['role' => 'user']);

        $this->seed(SubjectSeeder::class);
        $this->seed(QuestionSeeder::class);

        $classroom = Classroom::create(['name' => 'Kelas Uji', 'academic_year' => '2026/2027']);
        $classroom->students()->attach($student->id);

        $exam = Exam::create([
            'user_id' => $guru->id,
            'title' => 'Ujian Uji Coba',
            'description' => 'Dipakai untuk test otomatis',
            'duration_minutes' => 60,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addDay(),
            'is_published' => true,
        ]);
        $exam->questions()->attach(Question::limit($questions)->pluck('id'));
        $exam->classrooms()->attach($classroom->id);

        return [$exam->load('questions.options'), $guru, $student, $classroom];
    }
}
