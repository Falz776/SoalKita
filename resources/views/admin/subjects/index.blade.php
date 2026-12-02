<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mata Pelajaran</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between mb-4">
                    <form method="GET" class="flex gap-2">
                        <x-text-input name="q" placeholder="Cari nama atau kode..." :value="request('q')" />
                        <x-secondary-button type="submit">Cari</x-secondary-button>
                    </form>
                    <a href="{{ route('admin.subjects.create') }}">
                        <x-primary-button type="button">Tambah</x-primary-button>
                    </a>
                </div>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Kode</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $subject)
                            <tr class="border-b">
                                <td class="py-2">{{ $subject->code }}</td>
                                <td>{{ $subject->name }}</td>
                                <td>{{ $subject->description }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="text-indigo-600">Edit</a>
                                    <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" class="inline"
                                          onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 ml-2">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $subjects->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
