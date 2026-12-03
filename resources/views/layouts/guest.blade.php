@php
    $heading = match (true) {
        request()->routeIs('login') => ['Masuk ke SoalKita', 'Gunakan akun Anda untuk melanjutkan.'],
        request()->routeIs('register') => ['Buat akun baru', 'Daftar sebagai siswa untuk mulai mengerjakan ujian.'],
        default => ['SoalKita', 'Bank soal dan ujian online.'],
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'SoalKita') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800">
        <div class="min-h-screen lg:grid lg:grid-cols-2">
            <div class="relative hidden overflow-hidden bg-gradient-to-br from-sky-500 via-sky-600 to-slate-900 p-12 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-sky-300/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-sky-200/20 blur-3xl"></div>

                <a href="/" class="relative flex items-center gap-3">
                    <x-application-logo class="h-10 w-10 fill-current text-white" />
                    <span class="text-2xl font-bold tracking-tight">SoalKita</span>
                </a>

                <div class="relative">
                    <h2 class="text-4xl font-bold leading-tight">Bank soal dan ujian online dalam satu tempat.</h2>
                    <ul class="mt-8 space-y-4 text-sky-50">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/20 text-sm">&#10003;</span>
                            Susun soal pilihan ganda dan kelompokkan per mata pelajaran.
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/20 text-sm">&#10003;</span>
                            Ujian terjadwal dengan timer dan jawaban tersimpan otomatis.
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/20 text-sm">&#10003;</span>
                            Nilai dihitung otomatis dan bisa diekspor ke Excel dan PDF.
                        </li>
                    </ul>
                </div>

                <p class="relative text-sm text-sky-100">&copy; {{ date('Y') }} SoalKita</p>
            </div>

            <div class="flex min-h-screen flex-col justify-center bg-white px-6 py-12 sm:px-12">
                <div class="mx-auto w-full max-w-md">
                    <a href="/" class="mb-8 flex items-center gap-3 lg:hidden">
                        <x-application-logo class="h-9 w-9 fill-current text-sky-500" />
                        <span class="text-xl font-bold tracking-tight text-slate-900">SoalKita</span>
                    </a>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $heading[0] }}</h1>
                    <p class="mb-8 mt-1 text-sm text-slate-500">{{ $heading[1] }}</p>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
