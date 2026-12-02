<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Hasil: {{ $exam->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center">
                <div class="text-sm text-gray-500">Nilai Anda</div>
                <div class="text-5xl font-bold text-indigo-600">{{ rtrim(rtrim(number_format($attempt->score, 2), '0'), '.') }}</div>
                <div class="mt-2 text-sm text-gray-600">
                    Benar {{ $attempt->correct_count }} dari {{ $attempt->total_questions }} soal
                </div>
                <div class="mt-1 text-xs text-gray-400">Dikumpulkan {{ $attempt->finished_at->translatedFormat('d M Y H:i') }}</div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Pembahasan</h3>
                <div class="space-y-6 text-sm">
                    @foreach ($questions as $i => $q)
                        @php
                            $ans = $answers->get($q->id);
                            $selected = $ans?->question_option_id;
                        @endphp
                        <div>
                            <div class="mb-2"><span class="font-semibold">{{ $i + 1 }}.</span> {{ $q->body }}</div>
                            <ul class="space-y-1">
                                @foreach ($q->options as $opt)
                                    <li class="rounded px-3 py-1.5
                                        {{ $opt->is_correct ? 'bg-green-50 text-green-800 font-semibold' : ($selected === $opt->id ? 'bg-red-50 text-red-700' : 'text-gray-600') }}">
                                        {{ $opt->label }}. {{ $opt->body }}
                                        @if ($opt->is_correct) ✓ @endif
                                        @if ($selected === $opt->id && ! $opt->is_correct) (jawaban Anda) @endif
                                    </li>
                                @endforeach
                            </ul>
                            @if (! $selected)
                                <div class="mt-1 text-xs text-amber-600">Tidak dijawab.</div>
                            @endif
                            @if ($q->explanation)
                                <div class="mt-2 text-xs text-gray-500">Pembahasan: {{ $q->explanation }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('user.exams.index') }}" class="inline-block text-sm text-indigo-600 hover:underline">&larr; Kembali ke daftar ujian</a>
        </div>
    </div>
</x-app-layout>
