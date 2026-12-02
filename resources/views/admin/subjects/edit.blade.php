<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Mata Pelajaran</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="bg-white shadow-sm sm:rounded-lg p-6">
                @csrf @method('PUT')
                @include('admin.subjects._form')
                <div class="mt-6 flex gap-2">
                    <x-primary-button>Perbarui</x-primary-button>
                    <a href="{{ route('admin.subjects.index') }}"><x-secondary-button type="button">Batal</x-secondary-button></a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
