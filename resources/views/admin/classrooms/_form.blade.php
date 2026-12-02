<div class="space-y-5">
    <div>
        <x-input-label for="name" value="Nama Kelas" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                      :value="old('name', $classroom->name ?? '')" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="academic_year" value="Tahun Ajaran" />
        <x-text-input id="academic_year" name="academic_year" type="text" class="mt-1 block w-full"
                      placeholder="2026/2027" :value="old('academic_year', $classroom->academic_year ?? '')" />
        <x-input-error :messages="$errors->get('academic_year')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi (opsional)" />
        <textarea id="description" name="description" rows="3"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $classroom->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>
</div>
