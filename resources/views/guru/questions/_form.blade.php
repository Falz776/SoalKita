@php
    $opts = isset($question) ? $question->options->values() : collect();
    $correct = (int) old('correct', $opts->search(fn ($o) => $o->is_correct) ?: 0);
@endphp

<div class="space-y-5">
    <div>
        <x-input-label for="subject_id" value="Mata Pelajaran" />
        <select id="subject_id" name="subject_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">-- Pilih --</option>
            @foreach ($subjects as $s)
                <option value="{{ $s->id }}" @selected(old('subject_id', $question->subject_id ?? '') == $s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('subject_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="difficulty" value="Tingkat Kesulitan" />
        <select id="difficulty" name="difficulty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @foreach (['mudah', 'sedang', 'sulit'] as $d)
                <option value="{{ $d }}" @selected(old('difficulty', $question->difficulty ?? 'sedang') === $d)>{{ ucfirst($d) }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('difficulty')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="body" value="Teks Soal" />
        <textarea id="body" name="body" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('body', $question->body ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('body')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Pilihan Jawaban (pilih satu sebagai kunci)" />
        @foreach (range(0, 3) as $i)
            <div class="mt-2 flex items-center gap-3">
                <input type="radio" name="correct" value="{{ $i }}" @checked($correct === $i)>
                <span class="w-6 font-semibold">{{ chr(65 + $i) }}.</span>
                <input type="text" name="options[{{ $i }}][body]"
                       value="{{ old("options.$i.body", optional($opts->get($i))->body) }}"
                       class="block w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <x-input-error :messages="$errors->get("options.$i.body")" class="mt-1" />
        @endforeach
        <x-input-error :messages="$errors->get('options')" class="mt-2" />
        <x-input-error :messages="$errors->get('correct')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="explanation" value="Pembahasan (opsional)" />
        <textarea id="explanation" name="explanation" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('explanation', $question->explanation ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('explanation')" class="mt-2" />
    </div>
</div>
