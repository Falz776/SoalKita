<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Nama Mata Pelajaran" />
        <x-text-input id="name" name="name" class="block mt-1 w-full" :value="old('name', $subject->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="code" value="Kode" />
        <x-text-input id="code" name="code" class="block mt-1 w-full" :value="old('code', $subject->code ?? '')" required />
        <x-input-error :messages="$errors->get('code')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="description" value="Deskripsi" />
        <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $subject->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>
</div>
