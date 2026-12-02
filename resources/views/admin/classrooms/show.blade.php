<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $classroom->name }} <span class="text-sm font-normal text-gray-500">({{ $classroom->academic_year }})</span>
            </h2>
            <a href="{{ route('admin.classrooms.index') }}"><x-secondary-button type="button">&larr; Kembali</x-secondary-button></a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
            @endif

            @if ($classroom->description)
                <p class="text-gray-600">{{ $classroom->description }}</p>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Tambah Siswa</h3>
                @if ($available->isEmpty())
                    <p class="text-sm text-gray-500">Semua siswa sudah menjadi anggota kelas ini.</p>
                @else
                    <form method="POST" action="{{ route('admin.classrooms.students.store', $classroom) }}" class="flex gap-2">
                        @csrf
                        <select name="student_id" class="block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Pilih siswa --</option>
                            @foreach ($available as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                        <x-primary-button>Tambah</x-primary-button>
                    </form>
                    <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <h3 class="font-semibold text-gray-800 p-6 pb-3">Anggota Kelas ({{ $classroom->students->count() }})</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($classroom->students as $student)
                            <tr>
                                <td class="px-6 py-3">{{ $student->name }}</td>
                                <td class="px-6 py-3 text-gray-500">{{ $student->email }}</td>
                                <td class="px-6 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.classrooms.students.destroy', [$classroom, $student]) }}"
                                          onsubmit="return confirm('Keluarkan siswa ini dari kelas?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Keluarkan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-6 text-center text-gray-500">Belum ada siswa di kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
