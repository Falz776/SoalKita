@php
    $fmt = fn ($v) => $v === null ? '-' : rtrim(rtrim(number_format($v, 2), '0'), '.');
    $cards = [
        ['Peserta', $stats['participants']],
        ['Selesai', $stats['finished']],
        ['Mengerjakan', $stats['in_progress']],
        ['Belum mulai', $stats['not_started']],
        ['Rata-rata', $fmt($stats['average'])],
        ['Tertinggi', $fmt($stats['highest'])],
        ['Terendah', $fmt($stats['lowest'])],
    ];
    $query = request()->only('classroom_id');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Hasil: {{ $exam->title }}</h2>
            <a href="{{ route('guru.exams.show', $exam) }}"><x-secondary-button type="button">&larr; Kembali</x-secondary-button></a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($cards as [$label, $value])
                    <div class="rounded-lg bg-white p-4 shadow-sm">
                        <div class="text-xs text-gray-500">{{ $label }}</div>
                        <div class="text-2xl font-bold text-gray-800">{{ $value }}</div>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <form method="GET" class="flex gap-2">
                    <select name="classroom_id" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">Semua kelas</option>
                        @foreach ($classrooms as $c)
                            <option value="{{ $c->id }}" @selected(request('classroom_id') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <x-primary-button>Filter</x-primary-button>
                </form>

                <div class="flex gap-2">
                    <a href="{{ route('guru.exams.results.excel', [$exam] + $query) }}"><x-secondary-button type="button">Ekspor Excel</x-secondary-button></a>
                    <a href="{{ route('guru.exams.results.pdf', [$exam] + $query) }}"><x-secondary-button type="button">Ekspor PDF</x-secondary-button></a>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-left text-sm text-gray-600">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Kelas</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Nilai</th>
                            <th class="px-4 py-3">Benar</th>
                            <th class="px-4 py-3">Dikumpulkan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($rows as $i => $r)
                            <tr>
                                <td class="px-4 py-3">{{ $i + 1 }}</td>
                                <td class="px-4 py-3">{{ $r['name'] }}</td>
                                <td class="px-4 py-3">{{ $r['classroom'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="{{ $r['status'] === 'Selesai' ? 'text-green-700' : ($r['status'] === 'Mengerjakan' ? 'text-amber-600' : 'text-gray-400') }}">
                                        {{ $r['status'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-semibold">{{ $fmt($r['score']) }}</td>
                                <td class="px-4 py-3">{{ $r['correct'] !== null ? $r['correct'].'/'.$r['total'] : '-' }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $r['finished_at'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada peserta.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
