<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClassroomRequest;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        $classrooms = Classroom::withCount('students')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        return view('admin.classrooms.create');
    }

    public function store(ClassroomRequest $request)
    {
        $classroom = Classroom::create($request->validated());

        return redirect()->route('admin.classrooms.show', $classroom)
            ->with('success', 'Kelas berhasil dibuat. Tambahkan siswa di bawah.');
    }

    public function show(Classroom $classroom)
    {
        $classroom->load(['students' => fn ($q) => $q->orderBy('name')]);

        $available = User::where('role', 'user')
            ->whereNotIn('id', $classroom->students->pluck('id'))
            ->orderBy('name')
            ->get();

        return view('admin.classrooms.show', compact('classroom', 'available'));
    }

    public function edit(Classroom $classroom)
    {
        return view('admin.classrooms.edit', compact('classroom'));
    }

    public function update(ClassroomRequest $request, Classroom $classroom)
    {
        $classroom->update($request->validated());

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Classroom $classroom)
    {
        $classroom->delete();

        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil dihapus.');
    }

    public function addStudent(Request $request, Classroom $classroom)
    {
        $data = $request->validate([
            'student_id' => ['required', Rule::exists('users', 'id')->where('role', 'user')],
        ], [], ['student_id' => 'siswa']);

        $classroom->students()->syncWithoutDetaching([$data['student_id']]);

        return back()->with('success', 'Siswa berhasil ditambahkan ke kelas.');
    }

    public function removeStudent(Classroom $classroom, User $user)
    {
        $classroom->students()->detach($user->id);

        return back()->with('success', 'Siswa dikeluarkan dari kelas.');
    }
}
