<?php

namespace App\Services;

use App\Models\Exam;
use Illuminate\Support\Collection;

class ExamReport
{
    public function __construct(private Exam $exam, private ?int $classroomId = null)
    {
    }

    // Satu baris per siswa per kelas, termasuk siswa yang belum mulai.
    public function rows(): Collection
    {
        // Percobaan yang waktunya sudah habis tapi belum dikumpulkan dinilai sekarang.
        $this->exam->attempts()
            ->whereNull('finished_at')
            ->where('deadline_at', '<', now())
            ->get()
            ->each(fn ($attempt) => $attempt->finish());

        $attempts = $this->exam->attempts()->get()->keyBy('user_id');

        $classrooms = $this->exam->classrooms()
            ->when($this->classroomId, fn ($q, $id) => $q->where('classrooms.id', $id))
            ->with(['students' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        return $classrooms
            ->flatMap(fn ($classroom) => $classroom->students->map(function ($student) use ($classroom, $attempts) {
                $attempt = $attempts->get($student->id);

                return [
                    'user_id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'classroom' => $classroom->name,
                    'status' => ! $attempt ? 'Belum mulai' : ($attempt->isFinished() ? 'Selesai' : 'Mengerjakan'),
                    'score' => $attempt && $attempt->isFinished() ? $attempt->score : null,
                    'correct' => $attempt?->correct_count,
                    'total' => $attempt?->total_questions,
                    'finished_at' => $attempt?->finished_at?->translatedFormat('d M Y H:i'),
                ];
            }))
            ->sortBy(fn ($r) => [
                $r['status'] === 'Selesai' ? 0 : ($r['status'] === 'Mengerjakan' ? 1 : 2),
                -($r['score'] ?? 0),
                $r['name'],
            ])
            ->values();
    }

    public function stats(Collection $rows): array
    {
        $unique = $rows->unique('user_id');
        $finished = $unique->where('status', 'Selesai');
        $scores = $finished->pluck('score');

        return [
            'participants' => $unique->count(),
            'finished' => $finished->count(),
            'in_progress' => $unique->where('status', 'Mengerjakan')->count(),
            'not_started' => $unique->where('status', 'Belum mulai')->count(),
            'average' => $scores->isEmpty() ? null : round($scores->avg(), 2),
            'highest' => $scores->max(),
            'lowest' => $scores->min(),
        ];
    }
}
