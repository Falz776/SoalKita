<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $questions = Question::with('subject')
            ->where('user_id', auth()->id())
            ->when($request->q, fn ($q, $s) => $q->where('body', 'like', "%{$s}%"))
            ->when($request->subject_id, fn ($q, $v) => $q->where('subject_id', $v))
            ->when($request->difficulty, fn ($q, $v) => $q->where('difficulty', $v))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $subjects = Subject::orderBy('name')->get();

        return view('guru.questions.index', compact('questions', 'subjects'));
    }

    public function create()
    {
        return view('guru.questions.create', ['subjects' => Subject::orderBy('name')->get()]);
    }

    public function store(QuestionRequest $request)
    {
        DB::transaction(function () use ($request) {
            $question = Question::create($request->safe()->only(['subject_id', 'body', 'difficulty', 'explanation'])
                + ['user_id' => auth()->id()]);
            $this->syncOptions($question, $request);
        });

        return redirect()->route('guru.questions.index')->with('success', 'Soal berhasil ditambahkan.');
    }

    public function show(Question $question)
    {
        $this->authorizeOwner($question);

        return view('guru.questions.show', ['question' => $question->load('subject', 'options')]);
    }

    public function edit(Question $question)
    {
        $this->authorizeOwner($question);

        return view('guru.questions.edit', [
            'question' => $question->load('options'),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function update(QuestionRequest $request, Question $question)
    {
        $this->authorizeOwner($question);

        DB::transaction(function () use ($request, $question) {
            $question->update($request->safe()->only(['subject_id', 'body', 'difficulty', 'explanation']));
            $question->options()->delete();
            $this->syncOptions($question, $request);
        });

        return redirect()->route('guru.questions.index')->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        $this->authorizeOwner($question);
        $question->delete();

        return redirect()->route('guru.questions.index')->with('success', 'Soal berhasil dihapus.');
    }

    private function syncOptions(Question $question, QuestionRequest $request): void
    {
        foreach (array_values($request->input('options')) as $i => $opt) {
            $question->options()->create([
                'label' => chr(65 + $i),
                'body' => $opt['body'],
                'is_correct' => $i === (int) $request->input('correct'),
            ]);
        }
    }

    private function authorizeOwner(Question $question): void
    {
        abort_unless($question->user_id === auth()->id(), 403);
    }
}
