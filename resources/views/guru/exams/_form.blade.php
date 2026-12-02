@php
    $selQuestions = old('questions', isset($exam) ? $exam->questions->pluck('id')->all() : []);
    $selClassrooms = old('classrooms', isset($exam) ? $exam->classrooms->pluck('id')->all() : []);
    $fmt = fn ($d) => $d ? $d->format('Y-m-d\TH:i') : '';
@endphp

<div class="space-y-5">
    <div>
        <x-input-label for="title" value="Judul Ujian" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                      :value="old('title', $exam->title ?? '')" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi (opsional)" />
        <textarea id="description" name="description" rows="3"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $exam->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <x-input-label for="duration_minutes" value="Durasi (menit)" />
            <x-text-input id="duration_minutes" name="duration_minutes" type="number" min="1" max="300" class="mt-1 block w-full"
                          :value="old('duration_minutes', $exam->duration_minutes ?? 60)" />
            <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="starts_at" value="Mulai" />
            <input id="starts_at" name="starts_at" type="datetime-local"
                   value="{{ old('starts_at', $fmt($exam->starts_at ?? null)) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <x-input-error :messages="$errors->get('starts_at')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="ends_at" value="Selesai" />
            <input id="ends_at" name="ends_at" type="datetime-local"
                   value="{{ old('ends_at', $fmt($exam->ends_at ?? null)) }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <x-input-error :messages="$errors->get('ends_at')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label value="Kelas Peserta" />
        <div class="mt-2 flex flex-wrap gap-4">
            @foreach ($classrooms as $c)
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="classrooms[]" value="{{ $c->id }}"
                           @checked(in_array($c->id, $selClassrooms))>
                    <span>{{ $c->name }}</span>
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('classrooms')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Pilih Soal (dari bank soal Anda)" />
        <div class="mt-2 max-h-96 overflow-y-auto rounded-md border border-gray-200 p-3 space-y-4">
            @forelse ($questionGroups as $subjectName => $items)
                <div>
                    <div class="text-sm font-semibold text-gray-700">{{ $subjectName }}</div>
                    @foreach ($items as $q)
                        <label class="mt-1 flex items-start gap-2 text-sm">
                            <input type="checkbox" name="questions[]" value="{{ $q->id }}" class="mt-1"
                                   @checked(in_array($q->id, $selQuestions))>
                            <span>
                                {{ \Illuminate\Support\Str::limit($q->body, 100) }}
                                <span class="text-xs text-gray-500">({{ ucfirst($q->difficulty) }})</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @empty
                <p class="text-sm text-gray-500">Anda belum punya soal. Tambahkan dulu di Bank Soal.</p>
            @endforelse
        </div>
        <x-input-error :messages="$errors->get('questions')" class="mt-2" />
        <x-input-error :messages="$errors->get('questions.*')" class="mt-2" />
    </div>

    <div>
        <input type="hidden" name="is_published" value="0">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_published" value="1"
                   @checked(old('is_published', $exam->is_published ?? false))>
            <span>Terbitkan (siswa dapat melihat ujian ini)</span>
        </label>
        <x-input-error :messages="$errors->get('is_published')" class="mt-2" />
    </div>
</div>
