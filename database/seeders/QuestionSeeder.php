<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('role', 'guru')->first();
        if (! $guru) {
            return;
        }

        $bank = $this->bank();

        foreach (Subject::all() as $subject) {
            // Mapel yang tidak ada di bank di bawah tetap dapat soal contoh.
            $items = $bank[$subject->name] ?? $this->generik($subject->name);

            foreach ($items as [$body, $level, $options, $correct, $explanation]) {
                $q = Question::create([
                    'subject_id' => $subject->id,
                    'user_id' => $guru->id,
                    'body' => $body,
                    'difficulty' => $level,
                    'explanation' => $explanation,
                ]);

                foreach ($options as $i => $text) {
                    $q->options()->create([
                        'label' => chr(65 + $i),
                        'body' => $text,
                        'is_correct' => $i === $correct,
                    ]);
                }
            }
        }
    }

    private function generik(string $nama): array
    {
        return array_map(fn ($lv) => [
            "Contoh soal {$lv} untuk {$nama}.", $lv,
            ['Pilihan A', 'Pilihan B', 'Pilihan C', 'Pilihan D'], 0, 'Pembahasan contoh.',
        ], ['mudah', 'sedang', 'sulit']);
    }

    // Format: [teks soal, tingkat, [4 opsi], indeks kunci (0=A), pembahasan]
    private function bank(): array
    {
        return [
            'Matematika' => [
                ['Hasil dari 12 × 8 adalah ...', 'mudah',
                    ['96', '86', '108', '88'], 0, '12 × 8 = 96.'],
                ['Jika 2x + 5 = 17, maka nilai x adalah ...', 'sedang',
                    ['5', '6', '7', '11'], 1, '2x = 17 - 5 = 12, maka x = 6.'],
                ['Jumlah 10 suku pertama deret aritmetika 2, 5, 8, ... adalah ...', 'sulit',
                    ['145', '150', '155', '165'], 2,
                    'a = 2, b = 3. S10 = 10/2 × (2·2 + 9·3) = 5 × 31 = 155.'],
            ],
            'Bahasa Indonesia' => [
                ['Antonim kata "rajin" adalah ...', 'mudah',
                    ['Tekun', 'Giat', 'Ulet', 'Malas'], 3, 'Lawan kata rajin adalah malas.'],
                ['Kata baku yang tepat adalah ...', 'sedang',
                    ['Analisa', 'Resiko', 'Analisis', 'Nafas'], 2,
                    'Bentuk bakunya: analisis, risiko, napas.'],
                ['Kalimat yang efektif adalah ...', 'sulit',
                    ['Para hadirin-hadirin dimohon berdiri.',
                     'Para hadirin dimohon berdiri.',
                     'Hadirin sekalian semua dimohon berdiri.',
                     'Para hadirin sekalian-hadirin dimohon berdiri.'], 1,
                    '"Para" sudah menyatakan jamak, jadi tidak perlu diulang atau ditambah kata yang sama maknanya.'],
            ],
            'Bahasa Inggris' => [
                ['She ___ to school every day.', 'mudah',
                    ['go', 'goes', 'going', 'gone'], 1,
                    'Subjek orang ketiga tunggal pada simple present memakai verb + s/es.'],
                ['They have lived here ___ 2015.', 'sedang',
                    ['for', 'during', 'since', 'from'], 2,
                    '"Since" dipakai untuk titik waktu awal (2015); "for" untuk durasi.'],
                ['By the time we arrived, the movie ___.', 'sulit',
                    ['already started', 'has already started', 'already starts', 'had already started'], 3,
                    'Dua peristiwa lampau: yang lebih dulu terjadi memakai past perfect.'],
            ],
            'Ilmu Pengetahuan Alam' => [
                ['Planet yang paling dekat dengan Matahari adalah ...', 'mudah',
                    ['Venus', 'Bumi', 'Merkurius', 'Mars'], 2, 'Urutan: Merkurius, Venus, Bumi, Mars, ...'],
                ['Proses tumbuhan membuat makanan dengan bantuan cahaya matahari disebut ...', 'sedang',
                    ['Respirasi', 'Fotosintesis', 'Transpirasi', 'Fermentasi'], 1,
                    'Fotosintesis mengubah CO2 dan air menjadi glukosa dan oksigen.'],
                ['Sebuah mobil menempuh 120 m dalam waktu 20 s. Kecepatannya adalah ...', 'sulit',
                    ['0,17 m/s', '60 m/s', '2.400 m/s', '6 m/s'], 3, 'v = s / t = 120 / 20 = 6 m/s.'],
            ],
            'Ilmu Pengetahuan Sosial' => [
                ['Proklamasi kemerdekaan Indonesia dibacakan pada tanggal ...', 'mudah',
                    ['17 Agustus 1945', '1 Juni 1945', '28 Oktober 1928', '10 November 1945'], 0,
                    'Proklamasi dibacakan Soekarno-Hatta pada 17 Agustus 1945.'],
                ['Benua terluas di dunia adalah ...', 'sedang',
                    ['Afrika', 'Asia', 'Amerika', 'Eropa'], 1, 'Asia adalah benua terluas sekaligus terpadat.'],
                ['ASEAN didirikan di Bangkok pada tahun ...', 'sulit',
                    ['1945', '1955', '1967', '1975'], 2, 'Deklarasi Bangkok ditandatangani pada 8 Agustus 1967.'],
            ],
        ];
    }
}
