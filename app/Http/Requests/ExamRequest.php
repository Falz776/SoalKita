<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration_minutes' => ['required', 'integer', 'between:1,300'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'is_published' => ['required', 'boolean'],
            'classrooms' => ['required', 'array', 'min:1'],
            'classrooms.*' => ['exists:classrooms,id'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*' => [Rule::exists('questions', 'id')->where('user_id', $this->user()->id)],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul ujian',
            'description' => 'deskripsi',
            'duration_minutes' => 'durasi',
            'starts_at' => 'waktu mulai',
            'ends_at' => 'waktu selesai',
            'classrooms' => 'kelas',
            'questions' => 'soal',
        ];
    }
}
