<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-800">Dashboard Siswa</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-gradient-to-r from-sky-500 to-sky-600 p-6 text-white shadow-sm">
            <p class="text-sm text-sky-100">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h3 class="mt-1 text-2xl font-bold">Halo, {{ auth()->user()->name }}</h3>
            <p class="mt-1 text-sm text-sky-100">Cek ujian yang harus Anda kerjakan dan lihat riwayat nilai.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Ujian Tersedia" :value="$stats['available']" icon="pencil" />
            <x-stat-card label="Ujian Selesai" :value="$stats['done']" icon="check" tone="emerald" />
            <x-stat-card label="Rata-rata Nilai" :value="$stats['average']" icon="chart" tone="amber" />
            <x-stat-card label="Nilai Tertinggi" :value="$stats['best']" icon="chart" tone="rose" />
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-panel title="Ujian untuk Anda" :href="route('user.exams.index')">
                @forelse ($exams as $exam)
                    <div class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $exam->title }}</p>
                            <p class="truncate text-xs text-slate-500">
                                {{ $exam->starts_at->translatedFormat('d M Y H:i') }}
                                &middot; {{ $exam->duration_minutes }} menit
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            @if (in_array($exam->id, $finishedIds))
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Selesai</span>
                            @else
                                <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-medium text-sky-700">{{ $exam->time_status }}</span>
                            @endif
                            <a href="{{ route('user.exams.show', $exam) }}" class="font-medium text-sky-600 hover:underline">Buka</a>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-6 text-center text-sm text-slate-500">Belum ada ujian untuk kelas Anda.</p>
                @endforelse
            </x-panel>

            <x-panel title="Riwayat Nilai">
                @forelse ($attempts as $attempt)
                    <div class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $attempt->exam?->title }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $attempt->finished_at->translatedFormat('d M Y H:i') }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <x-score-badge :score="$attempt->score" />
                            <a href="{{ route('user.exams.result', $attempt->exam_id) }}" class="font-medium text-sky-600 hover:underline">Detail</a>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-6 text-center text-sm text-slate-500">Belum ada riwayat nilai.</p>
                @endforelse
            </x-panel>
        </div>
    </div>
</x-app-layout>
