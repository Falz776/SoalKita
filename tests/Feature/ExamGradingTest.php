<?php

namespace Tests\Feature;

use App\Models\AttemptAnswer;
use App\Models\ExamAttempt;
use App\Models\User;
use App\Services\ExamReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsExam;
use Tests\TestCase;

class ExamGradingTest extends TestCase
{
    use RefreshDatabase, BuildsExam;

    public function test_nilai_dihitung_otomatis_saat_dikumpulkan(): void
    {
        [$exam, , $student] = $this->makeExam(4);

        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => $student->id,
            'started_at' => now(),
            'deadline_at' => now()->addMinutes(60),
        ]);

        // 3 soal dijawab benar, 1 soal dijawab salah.
        foreach ($exam->questions as $i => $question) {
            $option = $i < 3
                ? $question->options->firstWhere('is_correct', true)
                : $question->options->firstWhere('is_correct', false);

            AttemptAnswer::create([
                'exam_attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'question_option_id' => $option->id,
            ]);
        }

        $attempt->finish();
        $attempt->refresh();

        $this->assertTrue($attempt->isFinished());
        $this->assertEquals(3, $attempt->correct_count);
        $this->assertEquals(4, $attempt->total_questions);
        $this->assertEquals(75, (float) $attempt->score);
    }

    public function test_soal_tidak_dijawab_dihitung_salah(): void
    {
        [$exam, , $student] = $this->makeExam(4);

        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => $student->id,
            'started_at' => now(),
            'deadline_at' => now()->addMinutes(60),
        ]);

        $attempt->finish();
        $attempt->refresh();

        $this->assertEquals(0, $attempt->correct_count);
        $this->assertEquals(0, (float) $attempt->score);
    }

    public function test_laporan_menampilkan_siswa_yang_belum_mulai(): void
    {
        [$exam] = $this->makeExam(4);

        $report = new ExamReport($exam);
        $rows = $report->rows();

        $this->assertCount(1, $rows);
        $this->assertSame('Belum mulai', $rows->first()['status']);
        $this->assertSame(1, $report->stats($rows)['not_started']);
    }

    public function test_laporan_menyelesaikan_percobaan_yang_waktunya_habis(): void
    {
        [$exam, , $student] = $this->makeExam(4);

        ExamAttempt::create([
            'exam_id' => $exam->id,
            'user_id' => $student->id,
            'started_at' => now()->subHours(2),
            'deadline_at' => now()->subHour(),
        ]);

        $rows = (new ExamReport($exam))->rows();

        $this->assertSame('Selesai', $rows->first()['status']);
        $this->assertNotNull($rows->first()['score']);
    }

    public function test_guru_lain_tidak_boleh_melihat_hasil_ujian(): void
    {
        [$exam] = $this->makeExam(4);
        $other = User::factory()->create(['role' => 'guru']);

        $this->actingAs($other)
            ->get(route('guru.exams.results', $exam))
            ->assertForbidden();
    }

    public function test_pemilik_ujian_bisa_membuka_hasil(): void
    {
        [$exam, $guru] = $this->makeExam(4);

        $this->actingAs($guru)
            ->get(route('guru.exams.results', $exam))
            ->assertOk()
            ->assertSee('Hasil: Ujian Uji Coba');
    }
}
