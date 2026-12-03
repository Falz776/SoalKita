@props(['score'])

@php
    $tone = $score >= 75
        ? 'bg-emerald-100 text-emerald-700'
        : ($score >= 50 ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700');
@endphp

<span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $tone }}">{{ rtrim(rtrim(number_format((float) $score, 1), '0'), '.') }}</span>
