<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
            public function run(): void
    {
        // Seed Users
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@telyuvoice.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        $staff = User::create([
            'name' => 'Staff Kemahasiswaan',
            'email' => 'staff@telyuvoice.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'staff',
        ]);

        $student1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@student.telkomuniversity.ac.id',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'student',
        ]);

        $student2 = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@student.telkomuniversity.ac.id',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'student',
        ]);

        // Seed Aspirations
        $aspiration1 = \App\Models\Aspiration::create([
            'user_id' => $student1->id,
            'title' => 'Kendala Server i-Gracias Saat Registrasi Mata Kuliah',
            'content' => 'Server i-Gracias selalu overload dan tidak bisa diakses setiap kali jadwal registrasi mata kuliah (FRS) dimulai. Hal ini menyebabkan banyak mahasiswa kesulitan mendapatkan kelas. Mohon kapasitas server ditingkatkan.',
            'category' => 'akademik',
            'type' => 'text',
            'is_anonymous' => false,
            'status' => 'pending',
        ]);

        $aspiration2 = \App\Models\Aspiration::create([
            'user_id' => $student2->id,
            'title' => 'Antrean Parkir Gerbang Depan Sangat Padat',
            'content' => 'Kemacetan parah sering terjadi di gerbang depan dekat gedung rektorat pada jam masuk kuliah pagi (07:30 - 08:30). Banyak mahasiswa terlambat kelas karena pemeriksaan KTM manual yang sangat lambat. Mohon pertimbangkan sistem tapping digital.',
            'category' => 'fasilitas',
            'type' => 'text',
            'is_anonymous' => false,
            'status' => 'proses',
        ]);

        $aspiration3 = \App\Models\Aspiration::create([
            'user_id' => $student1->id,
            'title' => 'Kerusakan Kursi Kuliah di Gedung Selaru Ruang 2.05',
            'content' => 'Terdapat sekitar 5 kursi kuliah yang sandarannya patah di ruang 2.05 Gedung Selaru. Hal ini mengganggu kenyamanan belajar mahasiswa. Terima kasih.',
            'category' => 'fasilitas',
            'type' => 'text',
            'is_anonymous' => true,
            'status' => 'selesai',
        ]);

        // Add some upvotes
        \App\Models\Upvote::create([
            'user_id' => $student2->id,
            'aspiration_id' => $aspiration1->id,
        ]);

        \App\Models\Upvote::create([
            'user_id' => $student1->id,
            'aspiration_id' => $aspiration2->id,
        ]);

        // Add some comments
        \App\Models\Comment::create([
            'user_id' => $student2->id,
            'aspiration_id' => $aspiration1->id,
            'content' => 'Iya betul, saya juga mengalami kendala yang sama. Setiap FRS selalu error 502 Bad Gateway.',
            'is_official' => false,
        ]);

        \App\Models\Comment::create([
            'user_id' => $staff->id,
            'aspiration_id' => $aspiration3->id,
            'content' => 'Terima kasih atas masukannya. Tim logistik kampus telah mengganti kursi yang rusak di ruang 2.05 Gedung Selaru dengan kursi baru per tanggal 3 Juli 2026.',
            'is_official' => true,
        ]);
    }
}
