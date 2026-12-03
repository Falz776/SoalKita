<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SoalKita - Bank Soal dan Ujian Online</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-white text-slate-800">
        <header class="border-b border-slate-100">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
                <a href="/" class="flex items-center gap-2">
                    <x-application-logo class="h-8 w-8 fill-current text-sky-500" />
                    <span class="text-lg font-bold tracking-tight">SoalKita</span>
                </a>
                <nav class="flex items-center gap-2 text-sm font-medium">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-sky-600 px-4 py-2 text-white hover:bg-sky-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 text-slate-600 hover:text-slate-900">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-lg bg-sky-600 px-4 py-2 text-white hover:bg-sky-500">Daftar</a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <section class="bg-gradient-to-b from-sky-50 to-white">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-16 lg:grid-cols-2 lg:py-24">
                <div>
                    <span class="inline-block rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">Bank soal dan ujian online</span>
                    <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl">Kelola soal dan ujian dengan lebih mudah.</h1>
                    <p class="mt-5 text-lg text-slate-600">SoalKita membantu guru menyusun bank soal, menjadwalkan ujian, dan melihat nilai siswa secara otomatis, tanpa koreksi manual.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500">Buka Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-sky-500">Masuk Sekarang</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Daftar sebagai Siswa</a>
                            @endif
                        @endauth
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-slate-900">Ujian Harian Campuran</p>
                        <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">Sisa 45:12</span>
                    </div>
                    <p class="mt-5 text-sm text-slate-500">Soal 3 dari 10</p>
                    <p class="mt-1 font-medium text-slate-900">Hasil dari 12 &times; 8 adalah ...</p>
                    <div class="mt-4 space-y-2 text-sm">
                        <div class="rounded-lg border border-slate-200 px-4 py-2.5">A. 86</div>
                        <div class="rounded-lg border border-sky-500 bg-sky-50 px-4 py-2.5 font-medium text-sky-700">B. 96</div>
                        <div class="rounded-lg border border-slate-200 px-4 py-2.5">C. 106</div>
                    </div>
                    <div class="mt-6">
                        <div class="flex justify-between text-xs text-slate-500"><span>Terjawab</span><span>6 / 10</span></div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100"><div class="h-2 w-3/5 rounded-full bg-sky-500"></div></div>
                    </div>
                </div>
            </div>
        </section>

        @php
            $features = [
                ['Bank Soal', 'Simpan soal pilihan ganda per mata pelajaran dan pakai ulang di banyak ujian.', 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                ['Ujian Terjadwal', 'Atur jadwal, durasi, dan kelas peserta. Siswa mengerjakan dengan timer dan autosave.', 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10'],
                ['Nilai dan Laporan', 'Nilai dihitung otomatis. Rekap hasil per ujian bisa diunduh sebagai Excel atau PDF.', 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
            ];
            $roles = [
                ['Admin', 'Mengelola mata pelajaran dan kelas beserta anggotanya.'],
                ['Guru', 'Menyusun bank soal, membuat ujian, lalu melihat dan mengekspor hasil.'],
                ['Siswa', 'Mengerjakan ujian sesuai jadwal dan melihat nilai setelah selesai.'],
            ];
        @endphp

        <section class="mx-auto max-w-6xl px-6 py-16">
            <h2 class="text-center text-3xl font-bold text-slate-900">Fitur utama</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($features as [$title, $text, $icon])
                    <div class="rounded-2xl border border-slate-200 p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-100 text-sky-600">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" /></svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">{{ $title }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="bg-slate-50">
            <div class="mx-auto max-w-6xl px-6 py-16">
                <h2 class="text-center text-3xl font-bold text-slate-900">Tiga peran pengguna</h2>
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($roles as [$name, $text])
                        <div class="rounded-2xl bg-white p-6 shadow-sm">
                            <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">{{ $name }}</span>
                            <p class="mt-4 text-sm text-slate-600">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-sky-600">
            <div class="mx-auto flex max-w-6xl flex-col items-center gap-4 px-6 py-12 text-center">
                <h2 class="text-2xl font-bold text-white">Siap mencoba SoalKita?</h2>
                @guest
                    <a href="{{ route('login') }}" class="rounded-lg bg-white px-6 py-3 text-sm font-semibold text-sky-700 hover:bg-sky-50">Masuk Sekarang</a>
                @endguest
            </div>
        </section>

        <footer class="border-t border-slate-100 py-6 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} SoalKita. Dibangun dengan Laravel.
        </footer>
    </body>
</html>
