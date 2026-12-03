<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-slate-800">Dashboard Admin</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-gradient-to-r from-sky-500 to-sky-600 p-6 text-white shadow-sm">
            <p class="text-sm text-sky-100">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h3 class="mt-1 text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h3>
            <p class="mt-1 text-sm text-sky-100">Kelola mata pelajaran dan kelas dari satu tempat.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <x-stat-card label="Mata Pelajaran" :value="$stats['subjects']" icon="book" />
            <x-stat-card label="Kelas" :value="$stats['classrooms']" icon="users" tone="emerald" />
            <x-stat-card label="Guru" :value="$stats['teachers']" icon="user" tone="amber" />
            <x-stat-card label="Siswa" :value="$stats['students']" icon="user" tone="rose" />
            <x-stat-card label="Ujian" :value="$stats['exams']" icon="pencil" />
            <x-stat-card label="Ujian Selesai Dikerjakan" :value="$stats['attempts']" icon="check" tone="emerald" />
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-panel title="Kelas Terbesar" :href="route('admin.classrooms.index')">
                @forelse ($classrooms as $classroom)
                    <div class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $classroom->name }}</p>
                            <p class="text-xs text-slate-500">{{ $classroom->academic_year }}</p>
                        </div>
                        <span class="shrink-0 text-slate-600">{{ $classroom->students_count }} siswa</span>
                    </div>
                @empty
                    <p class="px-5 py-6 text-center text-sm text-slate-500">Belum ada kelas.</p>
                @endforelse
            </x-panel>

            <x-panel title="Aktivitas Ujian Terbaru">
                @forelse ($recentAttempts as $attempt)
                    <div class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $attempt->user?->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $attempt->exam?->title }}</p>
                        </div>
                        <x-score-badge :score="$attempt->score" />
                    </div>
                @empty
                    <p class="px-5 py-6 text-center text-sm text-slate-500">Belum ada ujian yang dikerjakan.</p>
                @endforelse
            </x-panel>
        </div>
    </div>
</x-app-layout>
