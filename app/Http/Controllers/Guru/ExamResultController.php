<?php

namespace App\Http\Controllers\Guru;

use App\Exports\ExamResultsExport;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Services\ExamReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ExamResultController extends Controller
{
    public function show(Request $request, Exam $exam)
    {
        $this->authorizeOwner($exam);

        $report = $this->report($request, $exam);
        $rows = $report->rows();

        return view('guru.exams.results', [
            'exam' => $exam,
            'rows' => $rows,
            'stats' => $report->stats($rows),
            'classrooms' => $exam->classrooms()->orderBy('name')->get(),
        ]);
    }

    public function excel(Request $request, Exam $exam)
    {
        $this->authorizeOwner($exam);

        return Excel::download(
            new ExamResultsExport($this->report($request, $exam)->rows()),
            $this->filename($exam).'.xlsx'
        );
    }

    public function pdf(Request $request, Exam $exam)
    {
        $this->authorizeOwner($exam);

        $report = $this->report($request, $exam);
        $rows = $report->rows();
        $classroomId = $request->integer('classroom_id');

        return Pdf::loadView('guru.exams.results_pdf', [
            'exam' => $exam,
            'rows' => $rows,
            'stats' => $report->stats($rows),
            'classroomName' => $classroomId ? optional($exam->classrooms()->find($classroomId))->name : 'Semua kelas',
        ])->setPaper('a4')->download($this->filename($exam).'.pdf');
    }

    private function report(Request $request, Exam $exam): ExamReport
    {
        return new ExamReport($exam, $request->integer('classroom_id') ?: null);
    }

    private function filename(Exam $exam): string
    {
        return 'nilai-'.Str::slug($exam->title);
    }

    private function authorizeOwner(Exam $exam): void
    {
        abort_unless($exam->user_id === auth()->id(), 403);
    }
}
