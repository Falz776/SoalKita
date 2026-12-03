@props(['title', 'href' => null, 'linkText' => 'Lihat semua'])

<div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h3 class="font-semibold text-slate-900">{{ $title }}</h3>
        @if ($href)
            <a href="{{ $href }}" class="text-sm font-medium text-sky-600 hover:text-sky-500">{{ $linkText }}</a>
        @endif
    </div>
    <div class="divide-y divide-slate-100">
        {{ $slot }}
    </div>
</div>
