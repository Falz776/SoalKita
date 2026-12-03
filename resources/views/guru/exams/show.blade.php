<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $exam->title }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('guru.exams.results', $exam) }}"><x-secondary-button type="button">Hasil</x-secondary-button></a>
                <a href="{{ route('guru.exams.edit', $exam) }}"><x-secondary-button type="button">Edit</x-secondary-button></a>
                <a href="{{ route('guru.exams.index') }}"><x-secondary-button type="button">&larr; Kembali</x-secondary-button></a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                @if ($exam->description)
                    <p class="text-gray-700">{{ $exam->description }}</p>
                @endif
                <div><span class="text-gray-500">Jadwal:</span>
                    {{ $exam->starts_at->translatedFormat('d M Y H:i') }} s/d {{ $exam->ends_at->translatedFormat('d M Y H:i') }}</div>
                <div><span class="text-gray-500">Durasi:</span> {{ $exam->duration_minutes }} menit</div>
                <div><span class="text-gray-500">Status:</span>
                    {{ $exam->is_published ? 'Terbit' : 'Draf' }} ({{ $exam->time_status }})</div>
                <div><span class="text-gray-500">Kelas:</span>
                    {{ $exam->classrooms->pluck('name')->join(', ') }}</div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Daftar Soal ({{ $exam->questions->count() }})</h3>
                <ol class="list-decimal ml-5 space-y-4 text-sm">
                    @foreach ($exam->questions as $q)
                        <li>
                            <div>{{ $q->body }}
                                <span class="text-xs text-gray-500">({{ $q->subject->name }}, {{ ucfirst($q->difficulty) }})</span>
                            </div>
                            <ul class="mt-1 space-y-0.5">
                                @foreach ($q->options as $opt)
                                    <li class="{{ $opt->is_correct ? 'font-semibold text-green-700' : 'text-gray-600' }}">
                                        {{ $opt->label }}. {{ $opt->body }}{{ $opt->is_correct ? ' ✓' : '' }}
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</x-app-layout>
