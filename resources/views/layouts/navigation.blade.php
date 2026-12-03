@php
    $user = auth()->user();
    $role = $user->role;
    $roleLabel = ['admin' => 'Administrator', 'guru' => 'Guru', 'user' => 'Siswa'][$role] ?? ucfirst($role);
    $icons = [
        'home' => 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'book' => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
        'users' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'doc' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
        'pencil' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10',
    ];
@endphp

<div class="flex h-full w-full flex-col bg-slate-900 text-slate-300">
    <a href="{{ route('dashboard') }}" class="flex h-16 shrink-0 items-center gap-3 border-b border-slate-800 px-6">
        <x-application-logo class="h-8 w-8 fill-current text-sky-400" />
        <span class="text-lg font-bold tracking-tight text-white">SoalKita</span>
    </a>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('*.dashboard')" :icon="$icons['home']">Dashboard</x-sidebar-link>

        @if ($role === 'admin')
            <p class="px-3 pb-1 pt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Master Data</p>
            <x-sidebar-link :href="route('admin.subjects.index')" :active="request()->routeIs('admin.subjects.*')" :icon="$icons['book']">Mata Pelajaran</x-sidebar-link>
            <x-sidebar-link :href="route('admin.classrooms.index')" :active="request()->routeIs('admin.classrooms.*')" :icon="$icons['users']">Kelas</x-sidebar-link>
        @endif

        @if ($role === 'guru')
            <p class="px-3 pb-1 pt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Pengajaran</p>
            <x-sidebar-link :href="route('guru.questions.index')" :active="request()->routeIs('guru.questions.*')" :icon="$icons['doc']">Bank Soal</x-sidebar-link>
            <x-sidebar-link :href="route('guru.exams.index')" :active="request()->routeIs('guru.exams.*')" :icon="$icons['pencil']">Ujian</x-sidebar-link>
        @endif

        @if ($role === 'user')
            <p class="px-3 pb-1 pt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Belajar</p>
            <x-sidebar-link :href="route('user.exams.index')" :active="request()->routeIs('user.exams.*')" :icon="$icons['pencil']">Ujian Saya</x-sidebar-link>
        @endif
    </nav>

    <div class="shrink-0 border-t border-slate-800 p-4">
        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-sky-600 text-sm font-semibold text-white">
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-white">{{ $user->name }}</p>
                <p class="truncate text-xs text-slate-400">{{ $roleLabel }}</p>
            </div>
        </div>
        <div class="mt-3 grid grid-cols-2 gap-2">
            <a href="{{ route('profile.edit') }}" class="rounded-lg bg-slate-800 px-3 py-1.5 text-center text-xs font-medium text-slate-200 hover:bg-slate-700">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-red-600 hover:text-white">Keluar</button>
            </form>
        </div>
    </div>
</div>
