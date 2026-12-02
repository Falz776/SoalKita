<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelas</h2>
            <a href="{{ route('admin.classrooms.create') }}"><x-primary-button type="button">+ Tambah Kelas</x-primary-button></a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
            @endif

            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kelas..."
                       class="rounded-md border-gray-300 shadow-sm">
                <x-primary-button>Cari</x-primary-button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-left text-sm text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama Kelas</th>
                            <th class="px-4 py-3">Tahun Ajaran</th>
                            <th class="px-4 py-3">Jumlah Siswa</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($classrooms as $classroom)
                            <tr>
                                <td class="px-4 py-3">{{ $classroom->name }}</td>
                                <td class="px-4 py-3">{{ $classroom->academic_year }}</td>
                                <td class="px-4 py-3">{{ $classroom->students_count }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.classrooms.show', $classroom) }}" class="text-gray-700 hover:underline">Kelola Siswa</a>
                                    <a href="{{ route('admin.classrooms.edit', $classroom) }}" class="ml-3 text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.classrooms.destroy', $classroom) }}" class="inline"
                                          onsubmit="return confirm('Hapus kelas ini? Keanggotaan siswa ikut terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ml-3 text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada kelas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $classrooms->links() }}</div>
        </div>
    </div>
</x-app-layout>
