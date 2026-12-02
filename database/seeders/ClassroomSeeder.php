<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = collect(['Andi Pratama', 'Budi Santoso', 'Citra Lestari', 'Dewi Anggraini', 'Eko Wijaya', 'Fitri Handayani'])
            ->map(fn ($nama, $i) => User::factory()->create([
                'name' => $nama,
                'email' => 'siswa'.($i + 1).'@soalkita.test',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]));

        $demo = User::where('email', 'user@soalkita.test')->first();

        $ipa = Classroom::create(['name' => 'X IPA 1', 'academic_year' => '2026/2027', 'description' => 'Kelas 10 peminatan IPA.']);
        $ips = Classroom::create(['name' => 'X IPS 1', 'academic_year' => '2026/2027', 'description' => 'Kelas 10 peminatan IPS.']);

        $ipa->students()->attach(array_filter([$demo?->id, ...$siswa->take(3)->pluck('id')->all()]));
        $ips->students()->attach($siswa->slice(3)->pluck('id')->all());
    }
}
