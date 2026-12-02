<x-app-layout>
    <div x-data="{
            deadline: Date.now() + {{ $remaining }} * 1000,
            remaining: {{ $remaining }},
            answered: @js($answers->keys()->values()),
            total: {{ $questions->count() }},
            status: '',
            init() {
                const tick = () => {
                    this.remaining = Math.max(0, Math.round((this.deadline - Date.now()) / 1000));
                    if (this.remaining <= 0) {
                        clearInterval(this.timer);
                        this.$refs.form.submit();
                    }
                };
                tick();
                this.timer = setInterval(tick, 1000);
            },
            get clock() {
                const m = Math.floor(this.remaining / 60), s = this.remaining % 60;
                return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            },
            async save(questionId, optionId) {
                if (!this.answered.includes(questionId)) this.answered.push(questionId);
                this.status = 'Menyimpan...';
                try {
                    const res = await fetch('{{ route('user.exams.answer', $exam) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: JSON.stringify({ question_id: questionId, option_id: optionId }),
                    });
                    this.status = res.ok ? 'Tersimpan' : 'Gagal menyimpan, pilih ulang jawaban';
                } catch (e) {
                    this.status = 'Gagal menyimpan, periksa koneksi';
                }
            },
        }">

        <div class="sticky top-0 z-10 border-b bg-white shadow-sm">
            <div class="max-w-3xl mx-auto flex items-center justify-between px-4 py-3">
                <div>
                    <div class="font-semibold text-gray-800">{{ $exam->title }}</div>
                    <div class="text-xs text-gray-500">
                        Terjawab <span x-text="answered.length"></span>/<span x-text="total"></span>
                        <span class="ml-2" x-text="status"></span>
                    </div>
                </div>
                <div class="text-2xl font-mono font-bold"
                     :class="remaining <= 60 ? 'text-red-600' : 'text-gray-800'" x-text="clock"></div>
            </div>
        </div>

        <div class="py-6">
            <form x-ref="form" method="POST" action="{{ route('user.exams.submit', $exam) }}"
                  class="max-w-3xl mx-auto space-y-6 px-4"
                  @submit="if (!confirm(answered.length < total ? 'Masih ada ' + (total - answered.length) + ' soal belum dijawab. Kumpulkan sekarang?' : 'Kumpulkan jawaban sekarang?')) $event.preventDefault()">
                @csrf

                @foreach ($questions as $i => $q)
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <div class="mb-3 text-gray-900">
                            <span class="font-semibold">{{ $i + 1 }}.</span> {{ $q->body }}
                        </div>
                        <div class="space-y-2">
                            @foreach ($q->options as $opt)
                                <label class="flex cursor-pointer items-start gap-3 rounded-md border border-gray-200 p-3 hover:bg-gray-50">
                                    <input type="radio" name="q{{ $q->id }}" value="{{ $opt->id }}" class="mt-1"
                                           @checked(($answers[$q->id] ?? null) === $opt->id)
                                           @change="save({{ $q->id }}, {{ $opt->id }})">
                                    <span><span class="font-semibold">{{ $opt->label }}.</span> {{ $opt->body }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-end pb-8">
                    <x-primary-button>Kumpulkan Jawaban</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
