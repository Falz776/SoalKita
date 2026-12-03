<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExamResultsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(private Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows->values()->map(fn ($r, $i) => [
            $i + 1,
            $r['name'],
            $r['email'],
            $r['classroom'],
            $r['status'],
            $r['score'],
            $r['correct'],
            $r['total'],
            $r['finished_at'],
        ]);
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Email', 'Kelas', 'Status', 'Nilai', 'Benar', 'Total Soal', 'Dikumpulkan'];
    }
}
