<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Soal</h2>
            <a href="{{ route('guru.questions.edit', $question) }}"><x-secondary-button type="button">Edit</x-secondary-button></a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
            <div class="text-sm text-gray-500">
                {{ $question->subject->name }} &middot; {{ ucfirst($question->difficulty) }}
            </div>

            <p class="text-gray-900 whitespace-pre-line">{{ $question->body }}</p>

            <ul class="space-y-2">
                @foreach ($question->options as $opt)
                    <li class="flex items-start gap-3 rounded-md border p-3 {{ $opt->is_correct ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                        <span class="font-semibold">{{ $opt->label }}.</span>
                        <span class="flex-1">{{ $opt->body }}</span>
                        @if ($opt->is_correct)
                            <span class="text-sm font-semibold text-green-700">Kunci jawaban</span>
                        @endif
                    </li>
                @endforeach
            </ul>

            @if ($question->explanation)
                <div>
                    <h3 class="font-semibold text-gray-800">Pembahasan</h3>
                    <p class="text-gray-700 whitespace-pre-line">{{ $question->explanation }}</p>
                </div>
            @endif

            <a href="{{ route('guru.questions.index') }}" class="inline-block text-sm text-indigo-600 hover:underline">&larr; Kembali ke daftar</a>
        </div>
    </div>
</x-app-layout>
