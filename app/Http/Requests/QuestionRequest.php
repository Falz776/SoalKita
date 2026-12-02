<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id' => ['required', 'exists:subjects,id'],
            'body' => ['required', 'string', 'max:2000'],
            'difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'options' => ['required', 'array', 'size:4'],
            'options.*.body' => ['required', 'string', 'max:255'],
            'correct' => ['required', 'integer', 'between:0,3'],
        ];
    }

    public function attributes(): array
    {
        return [
            'subject_id' => 'mata pelajaran',
            'body' => 'teks soal',
            'difficulty' => 'tingkat kesulitan',
            'explanation' => 'pembahasan',
            'options.*.body' => 'pilihan jawaban',
            'correct' => 'kunci jawaban',
        ];
    }
}
