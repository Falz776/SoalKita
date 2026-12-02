<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Soal</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white shadow-sm sm:rounded-lg p-6">
            <form method="POST" action="{{ route('guru.questions.update', $question) }}">
                @csrf
                @method('PUT')
                @include('guru.questions._form')
                <div class="mt-6 flex gap-2">
                    <x-primary-button>Perbarui</x-primary-button>
                    <a href="{{ route('guru.questions.index') }}"><x-secondary-button type="button">Batal</x-secondary-button></a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
