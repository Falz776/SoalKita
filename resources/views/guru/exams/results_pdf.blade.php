@php
    $fmt = fn ($v) => $v === null ? '-' : rtrim(rtrim(number_format($v, 2), '0'), '.');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nilai {{ $exam->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        .muted { color: #666; }
        .summary { margin: 12px 0; }
        .summary td { padding: 2px 14px 2px 0; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th, table.data td { border: 1px solid #bbb; padding: 4px 6px; text-align: left; }
        table.data th { background: #eee; }
    </style>
</head>
<body>
    <h1>Laporan Nilai: {{ $exam->title }}</h1>
    <div class="muted">
        Kelas: {{ $classroomName }} &middot;
        Jadwal: {{ $exam->starts_at->translatedFormat('d M Y H:i') }} s/d {{ $exam->ends_at->translatedFormat('d M Y H:i') }} &middot;
        Dicetak: {{ now()->translatedFormat('d M Y H:i') }}
    </div>

    <table class="summary">
        <tr>
            <td>Peserta: <b>{{ $stats['participants'] }}</b></td>
            <td>Selesai: <b>{{ $stats['finished'] }}</b></td>
            <td>Rata-rata: <b>{{ $fmt($stats['average']) }}</b></td>
            <td>Tertinggi: <b>{{ $fmt($stats['highest']) }}</b></td>
            <td>Terendah: <b>{{ $fmt($stats['lowest']) }}</b></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Kelas</th><th>Status</th><th>Nilai</th><th>Benar</th><th>Dikumpulkan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r['name'] }}</td>
                    <td>{{ $r['classroom'] }}</td>
                    <td>{{ $r['status'] }}</td>
                    <td>{{ $fmt($r['score']) }}</td>
                    <td>{{ $r['correct'] !== null ? $r['correct'].'/'.$r['total'] : '-' }}</td>
                    <td>{{ $r['finished_at'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
