<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ujian</h2>
            <a href="{{ route('guru.exams.create') }}"><x-primary-button type="button">+ Buat Ujian</x-primary-button></a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul ujian..."
                       class="rounded-md border-gray-300 shadow-sm">
                <x-primary-button>Cari</x-primary-button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-left text-sm text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Jadwal</th>
                            <th class="px-4 py-3">Durasi</th>
                            <th class="px-4 py-3">Soal</th>
                            <th class="px-4 py-3">Kelas</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($exams as $exam)
                            <tr>
                                <td class="px-4 py-3">{{ $exam->title }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $exam->starts_at->translatedFormat('d M Y H:i') }}<br>
                                    <span class="text-gray-500">s/d {{ $exam->ends_at->translatedFormat('d M Y H:i') }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $exam->duration_minutes }} menit</td>
                                <td class="px-4 py-3">{{ $exam->questions_count }}</td>
                                <td class="px-4 py-3">{{ $exam->classrooms_count }}</td>
                                <td class="px-4 py-3">
                                    <span class="{{ $exam->is_published ? 'text-green-700' : 'text-gray-500' }}">
                                        {{ $exam->is_published ? 'Terbit' : 'Draf' }}
                                    </span><br>
                                    <span class="text-xs text-gray-500">{{ $exam->time_status }}</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('guru.exams.show', $exam) }}" class="text-gray-700 hover:underline">Lihat</a>
                                    <a href="{{ route('guru.exams.results', $exam) }}" class="ml-3 text-green-700 hover:underline">Hasil</a>
                                    <a href="{{ route('guru.exams.edit', $exam) }}" class="ml-3 text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('guru.exams.destroy', $exam) }}" class="inline"
                                          onsubmit="return confirm('Hapus ujian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ml-3 text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada ujian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $exams->links() }}</div>
        </div>
    </div>
</x-app-layout>
