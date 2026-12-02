<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('role', 'guru')->first();
        if (! $guru) {
            return;
        }

        $exam = Exam::create([
            'user_id' => $guru->id,
            'title' => 'Ujian Harian Campuran',
            'description' => 'Ujian contoh berisi soal dari beberapa mata pelajaran.',
            'duration_minutes' => 60,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addDays(7),
            'is_published' => true,
        ]);

        $exam->questions()->sync(Question::where('user_id', $guru->id)->inRandomOrder()->take(10)->pluck('id'));
        $exam->classrooms()->sync(Classroom::pluck('id'));
    }
}
