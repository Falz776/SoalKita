<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        $names = collect([
            'Adhitya Lingga Pratama', 'Afri Liani', 'Amelia Dwi Rahma', 'Anita Aulya',
            'Chintia Flora', 'Dynda Ayu Sastika', 'Elsya Afaren Putri', 'Faldi Hanif',
            'Faradilla Khairani Mazeti', 'Farid Rizky Adeval', 'Firnalia Amanda',
            'Fitri Lasmida Siringo-Ringo', 'Gadiza Nabila Ramadhani', 'Iqbal Nashrullah',
            'Istiqomah', 'Lathisa Shahla Aidillia Araito', 'Luisa Fernanda', 'M. Luthfi Saputra',
            'Muhammad Dafa Ariady', 'Nafisyah Salsabila', 'Naila Syakira Rachmadani',
            'Nashwa Isnainiah Sonsana', 'Noerzahra Ramadhani', 'Nurul Atiqah',
            'Putri Insani Kamelia', 'Rahmatia', 'Rasyidi Amara', 'Reva Ramadani Ananta',
            'Rifqi Fajrian', 'Rizka Nurdiansyah', 'Rizki Bayu Miftah', 'Sasta Araito Hutasoit',
            'Tahta Ilyarainallah', 'Taraleja Qudsia Gani', 'Tengku Nurhafizhah',
            'Wiyalda Marsarita', 'Yusuf Albarr Fahrozi', 'Zikra Rahmadani',
        ]);

        // Acak lalu bagi rata menjadi 3 kelompok.
        $groups = $names->shuffle()->split(3)->values();
        $kelas = ['Kelas A', 'Kelas B', 'Kelas C'];
        $demo = User::where('email', 'user@soalkita.test')->first();

        foreach ($kelas as $i => $namaKelas) {
            $classroom = Classroom::create([
                'name' => $namaKelas,
                'academic_year' => '2026/2027',
                'description' => 'Daftar siswa '.$namaKelas.'.',
            ]);

            $ids = $groups[$i]->map(fn ($nama) => User::factory()->create([
                'name' => $nama,
                'email' => Str::slug($nama, '.').'@soalkita.test',
                'password' => Hash::make('password'),
                'role' => 'user',
            ])->id)->all();

            // Akun demo (user@soalkita.test) ikut di Kelas A supaya bisa dipakai uji coba.
            if ($i === 0 && $demo) {
                $ids[] = $demo->id;
            }

            $classroom->students()->attach($ids);
        }
    }
}
