<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AttemptAnswer;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    public function index()
    {
        $exams = $this->availableExams()
            ->withCount('questions')
            ->with(['attempts' => fn ($q) => $q->where('user_id', auth()->id())])
            ->orderByDesc('starts_at')
            ->get();

        return view('user.exams.index', compact('exams'));
    }

    public function show(Exam $exam)
    {
        $this->authorizeExam($exam);
        $exam->loadCount('questions');

        return view('user.exams.show', [
            'exam' => $exam,
            'attempt' => $this->attemptOf($exam),
        ]);
    }

    public function start(Exam $exam)
    {
        $this->authorizeExam($exam);

        if ($this->attemptOf($exam)) {
            return redirect()->route('user.exams.take', $exam);
        }

        if (! now()->between($exam->starts_at, $exam->ends_at)) {
            return back()->with('error', 'Ujian ini sedang tidak dibuka.');
        }

        $deadline = now()->addMinutes($exam->duration_minutes);
        if ($deadline->gt($exam->ends_at)) {
            $deadline = $exam->ends_at->copy();
        }

        ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => auth()->id(),
            'started_at' => now(),
            'deadline_at' => $deadline,
        ]);

        return redirect()->route('user.exams.take', $exam);
    }

    public function take(Exam $exam)
    {
        $this->authorizeExam($exam);
        $attempt = $this->attemptOf($exam);

        if (! $attempt) {
            return redirect()->route('user.exams.show', $exam);
        }

        if ($attempt->isFinished()) {
            return redirect()->route('user.exams.result', $exam);
        }

        if ($attempt->isExpired()) {
            $attempt->finish();

            return redirect()->route('user.exams.result', $exam)->with('success', 'Waktu habis, jawaban dikumpulkan otomatis.');
        }

        $questions = $exam->questions()->with('options')->orderBy('questions.id')->get();
        $answers = $attempt->answers()->pluck('question_option_id', 'question_id');

        return view('user.exams.take', [
            'exam' => $exam,
            'attempt' => $attempt,
            'questions' => $questions,
            'answers' => $answers,
            'remaining' => $attempt->remainingSeconds(),
        ]);
    }

    public function answer(Request $request, Exam $exam)
    {
        $this->authorizeExam($exam);
        $attempt = $this->attemptOf($exam);

        if (! $attempt || $attempt->isFinished()) {
            return response()->json(['message' => 'Ujian sudah dikumpulkan.'], 409);
        }

        // Toleransi 5 detik untuk keterlambatan jaringan.
        if (now()->gt($attempt->deadline_at->copy()->addSeconds(5))) {
            return response()->json(['message' => 'Waktu habis.'], 422);
        }

        $data = $request->validate([
            'question_id' => ['required', 'integer', Rule::exists('exam_question', 'question_id')->where('exam_id', $exam->id)],
            'option_id' => ['required', 'integer', Rule::exists('question_options', 'id')->where('question_id', $request->input('question_id'))],
        ]);

        AttemptAnswer::updateOrCreate(
            ['exam_attempt_id' => $attempt->id, 'question_id' => $data['question_id']],
            ['question_option_id' => $data['option_id']],
        );

        return response()->json(['saved' => true]);
    }

    public function submit(Exam $exam)
    {
        $this->authorizeExam($exam);
        $attempt = $this->attemptOf($exam);

        abort_unless($attempt, 404);
        $attempt->finish();

        return redirect()->route('user.exams.result', $exam)->with('success', 'Jawaban berhasil dikumpulkan.');
    }

    public function result(Exam $exam)
    {
        $this->authorizeExam($exam);
        $attempt = $this->attemptOf($exam);

        if (! $attempt || ! $attempt->isFinished()) {
            return redirect()->route('user.exams.show', $exam);
        }

        return view('user.exams.result', [
            'exam' => $exam,
            'attempt' => $attempt,
            'questions' => $exam->questions()->with('options')->orderBy('questions.id')->get(),
            'answers' => $attempt->answers()->get()->keyBy('question_id'),
        ]);
    }

    private function availableExams()
    {
        return Exam::where('is_published', true)
            ->whereHas('classrooms.students', fn ($q) => $q->where('users.id', auth()->id()));
    }

    private function authorizeExam(Exam $exam): void
    {
        abort_unless($this->availableExams()->whereKey($exam->id)->exists(), 403);
    }

    private function attemptOf(Exam $exam): ?ExamAttempt
    {
        return ExamAttempt::where('exam_id', $exam->id)->where('user_id', auth()->id())->first();
    }
}
