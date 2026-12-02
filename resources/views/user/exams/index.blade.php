<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ujian Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-left text-sm text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Ujian</th>
                            <th class="px-4 py-3">Jadwal</th>
                            <th class="px-4 py-3">Durasi / Soal</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($exams as $exam)
                            @php $attempt = $exam->attempts->first(); @endphp
                            <tr>
                                <td class="px-4 py-3">{{ $exam->title }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $exam->starts_at->translatedFormat('d M Y H:i') }}<br>
                                    <span class="text-gray-500">s/d {{ $exam->ends_at->translatedFormat('d M Y H:i') }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $exam->duration_minutes }} menit<br>
                                    <span class="text-gray-500">{{ $exam->questions_count }} soal</span></td>
                                <td class="px-4 py-3">
                                    @if ($attempt && $attempt->isFinished())
                                        <span class="font-semibold text-green-700">Nilai {{ rtrim(rtrim(number_format($attempt->score, 2), '0'), '.') }}</span>
                                    @elseif ($attempt)
                                        <span class="text-amber-600">Sedang dikerjakan</span>
                                    @else
                                        {{ $exam->time_status }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('user.exams.show', $exam) }}" class="text-indigo-600 hover:underline">Buka</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada ujian untuk kelas Anda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
