<?php

namespace Tests\Feature;

use App\Models\AttemptAnswer;
use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsExam;
use Tests\TestCase;

class ExamTakingTest extends TestCase
{
    use RefreshDatabase, BuildsExam;

    public function test_siswa_bisa_memulai_ujian_dan_percobaan_tercatat(): void
    {
        [$exam, , $student] = $this->makeExam(4);

        $this->actingAs($student)
            ->post(route('user.exams.start', $exam))
            ->assertRedirect();

        $attempt = ExamAttempt::where('exam_id', $exam->id)->where('user_id', $student->id)->first();

        $this->assertNotNull($attempt);
        $this->assertNull($attempt->finished_at);
    }

    public function test_memulai_dua_kali_tidak_membuat_percobaan_ganda(): void
    {
        [$exam, , $student] = $this->makeExam(4);

        $this->actingAs($student)->post(route('user.exams.start', $exam));
        $this->actingAs($student)->post(route('user.exams.start', $exam));

        $this->assertSame(1, ExamAttempt::count());
    }

    public function test_autosave_menimpa_jawaban_lama_bukan_menambah(): void
    {
        [$exam, , $student] = $this->makeExam(4);
        $this->actingAs($student)->post(route('user.exams.start', $exam));

        $question = $exam->questions->first();
        $options = $question->options;

        $this->postJson(route('user.exams.answer', $exam), [
            'question_id' => $question->id,
            'option_id' => $options[0]->id,
        ])->assertSuccessful();

        $this->postJson(route('user.exams.answer', $exam), [
            'question_id' => $question->id,
            'option_id' => $options[1]->id,
        ])->assertSuccessful();

        $this->assertSame(1, AttemptAnswer::count());
        $this->assertSame($options[1]->id, AttemptAnswer::first()->question_option_id);
    }

    public function test_submit_menyelesaikan_percobaan_dan_menghitung_nilai(): void
    {
        [$exam, , $student] = $this->makeExam(4);
        $this->actingAs($student)->post(route('user.exams.start', $exam));

        $question = $exam->questions->first();
        $this->postJson(route('user.exams.answer', $exam), [
            'question_id' => $question->id,
            'option_id' => $question->options->firstWhere('is_correct', true)->id,
        ])->assertSuccessful();

        $this->post(route('user.exams.submit', $exam))->assertRedirect();

        $attempt = ExamAttempt::first();
        $this->assertTrue($attempt->isFinished());
        $this->assertEquals(1, $attempt->correct_count);
        $this->assertEquals(25, (float) $attempt->score);
    }

    public function test_siswa_di_luar_kelas_tidak_bisa_memulai_ujian(): void
    {
        [$exam] = $this->makeExam(4);
        $outsider = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($outsider)->post(route('user.exams.start', $exam));

        $this->assertContains($response->getStatusCode(), [403, 404]);
        $this->assertSame(0, ExamAttempt::count());
    }
}
