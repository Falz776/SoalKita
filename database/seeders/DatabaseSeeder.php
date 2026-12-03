<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SubjectSeeder::class);

        $akun = [
            'admin' => 'Admin SoalKita',
            'guru'  => 'Guru Demo',
            'user'  => 'User Demo',
        ];

        foreach ($akun as $role => $name) {
            User::factory()->create([
                'name' => $name,
                'email' => "{$role}@soalkita.test",
                'password' => Hash::make('password'),
                'role' => $role,
            ]);
        }

        $this->call(QuestionSeeder::class);
        $this->call(ClassroomSeeder::class);
        $this->call(ExamSeeder::class);
        $this->call(AttemptSeeder::class);
    }
}
