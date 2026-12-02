<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamRequest;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $exams = Exam::withCount(['questions', 'classrooms'])
            ->where('user_id', auth()->id())
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->latest('starts_at')
            ->paginate(10)
            ->withQueryString();

        return view('guru.exams.index', compact('exams'));
    }

    public function create()
    {
        return view('guru.exams.create', $this->formData());
    }

    public function store(ExamRequest $request)
    {
        $exam = DB::transaction(function () use ($request) {
            $exam = Exam::create($this->examData($request) + ['user_id' => auth()->id()]);
            $exam->questions()->sync($request->input('questions'));
            $exam->classrooms()->sync($request->input('classrooms'));

            return $exam;
        });

        return redirect()->route('guru.exams.show', $exam)->with('success', 'Ujian berhasil dibuat.');
    }

    public function show(Exam $exam)
    {
        $this->authorizeOwner($exam);
        $exam->load('classrooms', 'questions.subject', 'questions.options');

        return view('guru.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $this->authorizeOwner($exam);
        $exam->load('questions', 'classrooms');

        return view('guru.exams.edit', $this->formData() + ['exam' => $exam]);
    }

    public function update(ExamRequest $request, Exam $exam)
    {
        $this->authorizeOwner($exam);

        DB::transaction(function () use ($request, $exam) {
            $exam->update($this->examData($request));
            $exam->questions()->sync($request->input('questions'));
            $exam->classrooms()->sync($request->input('classrooms'));
        });

        return redirect()->route('guru.exams.show', $exam)->with('success', 'Ujian berhasil diperbarui.');
    }

    public function destroy(Exam $exam)
    {
        $this->authorizeOwner($exam);
        $exam->delete();

        return redirect()->route('guru.exams.index')->with('success', 'Ujian berhasil dihapus.');
    }

    private function examData(ExamRequest $request): array
    {
        return $request->safe()->only([
            'title', 'description', 'duration_minutes', 'starts_at', 'ends_at', 'is_published',
        ]);
    }

    private function formData(): array
    {
        return [
            'classrooms' => Classroom::orderBy('name')->get(),
            'questionGroups' => Question::with('subject')
                ->where('user_id', auth()->id())
                ->orderBy('subject_id')
                ->get()
                ->groupBy(fn ($q) => $q->subject->name),
        ];
    }

    private function authorizeOwner(Exam $exam): void
    {
        abort_unless($exam->user_id === auth()->id(), 403);
    }
}
