<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-800">Dashboard Guru</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-gradient-to-r from-sky-500 to-sky-600 p-6 text-white shadow-sm">
            <p class="text-sm text-sky-100">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h3 class="mt-1 text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h3>
            <p class="mt-1 text-sm text-sky-100">Susun soal, jadwalkan ujian, dan pantau hasil siswa.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Soal Saya" :value="$stats['questions']" icon="doc" />
            <x-stat-card label="Ujian Saya" :value="$stats['exams']" icon="pencil" tone="emerald" />
            <x-stat-card label="Ujian Terbit" :value="$stats['published']" icon="check" tone="amber" />
            <x-stat-card label="Rata-rata Nilai" :value="$stats['average']" icon="chart" tone="rose" />
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-panel title="Ujian Mendatang dan Berlangsung" :href="route('guru.exams.index')">
                @forelse ($exams as $exam)
                    <div class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $exam->title }}</p>
                            <p class="truncate text-xs text-slate-500">
                                {{ $exam->starts_at->translatedFormat('d M Y H:i') }}
                                &middot; {{ $exam->questions_count }} soal
                                &middot; {{ $exam->attempts_count }} peserta
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <span class="rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-medium text-sky-700">{{ $exam->time_status }}</span>
                            <a href="{{ route('guru.exams.results', $exam) }}" class="font-medium text-sky-600 hover:underline">Hasil</a>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-6 text-center text-sm text-slate-500">Belum ada ujian yang akan datang.</p>
                @endforelse
            </x-panel>

            <x-panel title="Hasil Terbaru">
                @forelse ($recentAttempts as $attempt)
                    <div class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $attempt->user?->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $attempt->exam?->title }}</p>
                        </div>
                        <x-score-badge :score="$attempt->score" />
                    </div>
                @empty
                    <p class="px-5 py-6 text-center text-sm text-slate-500">Belum ada siswa yang menyelesaikan ujian.</p>
                @endforelse
            </x-panel>
        </div>
    </div>
</x-app-layout>
