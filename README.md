# SoalKita

Aplikasi web **bank soal dan ujian online** berbasis Laravel 13. Guru menyusun bank soal dan ujian, siswa mengerjakan ujian dengan timer dan nilai otomatis, lalu guru melihat serta mengekspor hasilnya ke Excel dan PDF.

## Daftar Isi

- [Fitur](#fitur)
- [Tampilan](#tampilan)
- [Teknologi](#teknologi)
- [Konsep Laravel yang Dipakai](#konsep-laravel-yang-dipakai)
- [Teknologi Tambahan](#teknologi-tambahan)
- [ERD](#erd)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Struktur Route](#struktur-route)
- [Pengujian](#pengujian)
- [Alur Git](#alur-git)
- [Referensi dan Penggunaan AI](#referensi-dan-penggunaan-ai)

## Fitur

### Admin
- Kelola mata pelajaran (CRUD)
- Kelola kelas (CRUD) beserta tahun ajaran
- Tambah dan hapus siswa dari kelas

### Guru
- **Bank soal**: CRUD soal pilihan ganda (4 pilihan, satu jawaban benar), tingkat kesulitan, pembahasan, pencarian, filter, dan paginasi
- **Ujian**: judul, deskripsi, durasi, jadwal mulai dan selesai, pilih soal dan kelas peserta, status terbit
- **Hasil ujian**: ringkasan (peserta, selesai, rata-rata, tertinggi, terendah), tabel nilai per siswa, filter kelas
- **Ekspor** hasil ke Excel (`.xlsx`) dan PDF

### Siswa
- Melihat ujian yang tersedia untuk kelasnya
- Mengerjakan ujian dengan **timer**, **autosave** jawaban, dan pengumpulan manual atau otomatis saat waktu habis
- Melihat nilai dan pembahasan setelah selesai

### Aturan ujian
- Satu siswa hanya boleh satu percobaan per ujian
- Batas waktu dihitung di server: `min(waktu mulai + durasi, waktu ujian berakhir)`
- Percobaan yang waktunya habis otomatis dinilai saat dibuka guru atau siswa
- Soal yang tidak dijawab dihitung salah

- **Dashboard per peran** dengan kartu statistik dan ringkasan terbaru (admin, guru, siswa)
- **Antarmuka responsif** berlayout sidebar bertema biru muda, lengkap dengan halaman depan dan login bertema SoalKita
- **Lokalisasi Bahasa Indonesia** memakai `lang/id.json` dan `APP_LOCALE=id`

## Tampilan

**Halaman depan**

![Halaman depan](docs/screenshots/landing.png)

**Dashboard admin**

![Dashboard admin](docs/screenshots/dashboard-admin.png)

**Dashboard guru**

![Dashboard guru](docs/screenshots/dashboard-guru.png)

**Dashboard siswa**

![Dashboard siswa](docs/screenshots/dashboard-siswa.png)

**Bank soal (guru)**

![Bank soal (guru)](docs/screenshots/bank-soal.png)

**Mulai ujian (siswa)**

![Mulai ujian (siswa)](docs/screenshots/mulai-ujian.png)

**Pengerjaan ujian dengan timer dan autosave**

![Pengerjaan ujian dengan timer dan autosave](docs/screenshots/pengerjaan.png)

**Hasil ujian (siswa)**

![Hasil ujian (siswa)](docs/screenshots/hasil-siswa.png)

Contoh laporan nilai hasil ekspor PDF: [docs/contoh-laporan-nilai.pdf](docs/contoh-laporan-nilai.pdf)

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Framework | Laravel 13, PHP 8.4 |
| Autentikasi | Laravel Breeze (Blade) |
| Frontend | Blade, Tailwind CSS, Alpine.js, Vite |
| Database | MySQL (pengujian memakai SQLite in-memory) |
| Ekspor | maatwebsite/excel, barryvdh/laravel-dompdf |

## Konsep Laravel yang Dipakai

- **MVC** dan **resource controller** untuk CRUD
- **Eloquent ORM**: relasi one-to-many, many-to-many (pivot), `casts()`, accessor
- **Migration, seeder, dan factory** untuk struktur dan data contoh
- **Form Request** untuk validasi, lengkap dengan nama atribut berbahasa Indonesia
- **Middleware** kustom `RoleMiddleware` (alias `role`) untuk akses per peran
- **Route group** berprefiks `admin`, `guru`, dan `user`, serta **route model binding**
- **Blade components** dan layout bersama (`x-app-layout`)
- **Database transaction** saat menyimpan ujian dan soal
- **Service class** (`ExamReport`) untuk logika laporan
- **Otorisasi kepemilikan**: guru hanya bisa mengelola soal dan ujian miliknya (`abort_unless(..., 403)`)
- **Feature test** dengan `RefreshDatabase`

## Teknologi Tambahan

1. **Ekspor Excel** dengan `maatwebsite/excel` (`FromCollection`, `WithHeadings`, `ShouldAutoSize`)
2. **Ekspor PDF** dengan `barryvdh/laravel-dompdf`
3. **Autosave dan timer** menggunakan Alpine.js dan `fetch` dengan token CSRF
4. **Penilaian otomatis** di sisi server (`ExamAttempt::finish()`)

## ERD

Diagram lengkap ada di [`docs/erd.md`](docs/erd.md).

Ringkasan relasi: `subjects` memiliki banyak `questions`; `questions` memiliki `question_options`; `exams` dan `questions` berelasi many-to-many; `exams` dan `classrooms` berelasi many-to-many; `classrooms` dan siswa (`users`) berelasi many-to-many; `exam_attempts` menyimpan percobaan siswa dan `attempt_answers` menyimpan jawabannya.

## Instalasi

Kebutuhan: PHP 8.3 atau lebih baru dengan ekstensi `gd`, `zip`, `mbstring`, `pdo_mysql`; Composer; Node.js dan npm; MySQL.

```bash
git clone https://github.com/Falz776/SoalKita.git
cd SoalKita

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Buat database `soalkita` di MySQL, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=soalkita
DB_USERNAME=root
DB_PASSWORD=

APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
```

Lanjutkan dengan migrasi, data contoh, dan build aset:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Proses seeding memakan waktu sekitar 8 detik karena membuat 38 akun siswa.

## Akun Demo

Semua akun memakai password `password`.

| Peran | Email |
| --- | --- |
| Admin | admin@soalkita.test |
| Guru | guru@soalkita.test |
| Siswa | user@soalkita.test |

Seeder juga membuat 38 siswa yang dibagi acak ke Kelas A, B, dan C, 3 soal per mata pelajaran, satu ujian contoh ("Ujian Harian Campuran"), dan sekitar 29 percobaan siswa agar halaman hasil langsung terisi. Akun siswa demo sengaja belum mengerjakan ujian supaya bisa dipakai uji coba.

## Struktur Route

| Prefiks | Peran | Contoh |
| --- | --- | --- |
| `/admin` | admin | `admin/classrooms`, `admin/subjects` |
| `/guru` | guru | `guru/questions`, `guru/exams`, `guru/exams/{exam}/results` |
| `/user` | siswa | `user/exams`, `user/exams/{exam}/take` |

Daftar lengkap: `php artisan route:list`.

## Pengujian

```bash
php artisan test
```

Pengujian memakai SQLite in-memory (lihat `phpunit.xml`), jadi tidak menyentuh database MySQL. Cakupan utama:

- `RoleAccessTest`: tamu diarahkan ke login, setiap peran hanya bisa membuka halaman miliknya
- `ExamGradingTest`: perhitungan nilai otomatis, soal kosong dihitung salah, laporan hasil, otorisasi pemilik ujian
- `ExamTakingTest`: memulai ujian, percobaan tidak ganda, autosave menimpa jawaban, pengumpulan, siswa di luar kelas ditolak

## Alur Git

Pengembangan dilakukan bertahap dengan satu branch per fitur, tiga commit kecil per fitur, lalu digabung ke `main`:

`feature/authentication` → `feature/subjects` → `feature/question-bank` → `feature/classrooms` → `feature/exams` → `feature/exam-attempts` → `feature/exam-results` → `feature/testing` → `feature/docs` → `feature/ui`

## Referensi dan Penggunaan AI

- Dokumentasi resmi [Laravel 13](https://laravel.com/docs), Laravel Breeze, Tailwind CSS, dan Alpine.js
- Paket [maatwebsite/excel](https://laravel-excel.com) untuk ekspor Excel dan [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) untuk ekspor PDF
- Penggunaan AI: Claude (Anthropic) dipakai sebagai alat bantu untuk merancang struktur pengerjaan aplikasi yang kalu  disesuaikan oleh pengembang.
