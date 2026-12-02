<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Bank Soal</h2>
            <a href="{{ route('guru.questions.create') }}"><x-primary-button type="button">+ Tambah Soal</x-primary-button></a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-4 flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari teks soal..."
                       class="rounded-md border-gray-300 shadow-sm">
                <select name="subject_id" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">Semua mapel</option>
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}" @selected(request('subject_id') == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
                <select name="difficulty" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">Semua tingkat</option>
                    @foreach (['mudah', 'sedang', 'sulit'] as $d)
                        <option value="{{ $d }}" @selected(request('difficulty') === $d)>{{ ucfirst($d) }}</option>
                    @endforeach
                </select>
                <x-primary-button>Filter</x-primary-button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-left text-sm text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Soal</th>
                            <th class="px-4 py-3">Mapel</th>
                            <th class="px-4 py-3">Tingkat</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($questions as $question)
                            <tr>
                                <td class="px-4 py-3">{{ \Illuminate\Support\Str::limit($question->body, 90) }}</td>
                                <td class="px-4 py-3">{{ $question->subject->name }}</td>
                                <td class="px-4 py-3">{{ ucfirst($question->difficulty) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('guru.questions.show', $question) }}" class="text-gray-700 hover:underline">Lihat</a>
                                    <a href="{{ route('guru.questions.edit', $question) }}" class="ml-3 text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('guru.questions.destroy', $question) }}" class="inline"
                                          onsubmit="return confirm('Hapus soal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ml-3 text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada soal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $questions->links() }}</div>
        </div>
    </div>
</x-app-layout>
