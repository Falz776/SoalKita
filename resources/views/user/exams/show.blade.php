<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $exam->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('error'))
                <div class="rounded bg-red-100 p-3 text-red-800">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                @if ($exam->description)
                    <p class="text-gray-700">{{ $exam->description }}</p>
                @endif
                <div><span class="text-gray-500">Jumlah soal:</span> {{ $exam->questions_count }}</div>
                <div><span class="text-gray-500">Durasi:</span> {{ $exam->duration_minutes }} menit</div>
                <div><span class="text-gray-500">Dibuka:</span>
                    {{ $exam->starts_at->translatedFormat('d M Y H:i') }} s/d {{ $exam->ends_at->translatedFormat('d M Y H:i') }}</div>
                <ul class="mt-3 list-disc ml-5 text-gray-600">
                    <li>Jawaban tersimpan otomatis setiap Anda memilih.</li>
                    <li>Timer berjalan terus walaupun halaman ditutup.</li>
                    <li>Ujian hanya bisa dikerjakan satu kali.</li>
                </ul>
            </div>

            <div>
                @if ($attempt && $attempt->isFinished())
                    <a href="{{ route('user.exams.result', $exam) }}"><x-primary-button type="button">Lihat Hasil</x-primary-button></a>
                @elseif ($attempt)
                    <a href="{{ route('user.exams.take', $exam) }}"><x-primary-button type="button">Lanjutkan Mengerjakan</x-primary-button></a>
                @elseif ($exam->time_status === 'Berlangsung')
                    <form method="POST" action="{{ route('user.exams.start', $exam) }}"
                          onsubmit="return confirm('Mulai ujian sekarang? Timer langsung berjalan.')">
                        @csrf
                        <x-primary-button>Mulai Ujian</x-primary-button>
                    </form>
                @else
                    <p class="text-gray-500">Ujian ini {{ strtolower($exam->time_status) }}.</p>
                @endif
                <a href="{{ route('user.exams.index') }}" class="ml-3 text-sm text-indigo-600 hover:underline">&larr; Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>
