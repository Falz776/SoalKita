<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $stats = [
            'subjects' => Subject::count(),
            'classrooms' => Classroom::count(),
            'teachers' => User::where('role', 'guru')->count(),
            'students' => User::where('role', 'user')->count(),
            'exams' => Exam::count(),
            'attempts' => ExamAttempt::whereNotNull('finished_at')->count(),
        ];

        $classrooms = Classroom::withCount('students')
            ->orderByDesc('students_count')
            ->limit(5)
            ->get();

        $recentAttempts = ExamAttempt::with(['user', 'exam'])
            ->whereNotNull('finished_at')
            ->latest('finished_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'classrooms', 'recentAttempts'));
    }

    public function guru(Request $request)
    {
        $id = $request->user()->id;

        $finished = ExamAttempt::whereNotNull('finished_at')
            ->whereHas('exam', fn ($q) => $q->where('user_id', $id));

        $stats = [
            'questions' => Question::where('user_id', $id)->count(),
            'exams' => Exam::where('user_id', $id)->count(),
            'published' => Exam::where('user_id', $id)->where('is_published', true)->count(),
            'average' => round((float) (clone $finished)->avg('score'), 1),
        ];

        $exams = Exam::where('user_id', $id)
            ->where('ends_at', '>=', now())
            ->withCount(['questions', 'attempts'])
            ->orderBy('starts_at')
            ->limit(5)
            ->get();

        $recentAttempts = (clone $finished)
            ->with(['user', 'exam'])
            ->latest('finished_at')
            ->limit(5)
            ->get();

        return view('guru.dashboard', compact('stats', 'exams', 'recentAttempts'));
    }

    public function user(Request $request)
    {
        $user = $request->user();
        $classroomIds = $user->classrooms()->pluck('classrooms.id');

        $finishedIds = ExamAttempt::where('user_id', $user->id)
            ->whereNotNull('finished_at')
            ->pluck('exam_id')
            ->all();

        $upcoming = Exam::where('is_published', true)
            ->where('ends_at', '>=', now())
            ->whereHas('classrooms', fn ($q) => $q->whereIn('classrooms.id', $classroomIds));

        $history = ExamAttempt::with('exam')
            ->where('user_id', $user->id)
            ->whereNotNull('finished_at');

        $stats = [
            'available' => (clone $upcoming)->whereNotIn('id', $finishedIds)->count(),
            'done' => (clone $history)->count(),
            'average' => round((float) (clone $history)->avg('score'), 1),
            'best' => (float) (clone $history)->max('score'),
        ];

        $exams = (clone $upcoming)->orderBy('starts_at')->limit(5)->get();
        $attempts = (clone $history)->latest('finished_at')->limit(5)->get();

        return view('user.dashboard', compact('stats', 'exams', 'attempts', 'finishedIds'));
    }
}
