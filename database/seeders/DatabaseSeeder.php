<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Admin TPQ
        User::create([
            'name' => 'Administrator TPQ',
            'email' => 'admin@tpq.com',
            'password' => Hash::make('admin123'), // Password admin
            'role' => 'admin',
        ]);

        // 2. Membuat Akun Orang Tua (Wali Murid)
        $ortu = User::create([
            'name' => 'Orang Tua Arsyan',
            'email' => 'ortu.arsyan@gmail.com',
            'nis' => '10123001', // NIS anak dijadikan username
            'tanggal_lahir' => '2010-05-12', // Format YYYY-MM-DD
            'password' => Hash::make('12052010'), // Password dari DDMMYYYY
            'role' => 'orang_tua',
        ]);

        // 3. Membuat Data Siswa (Anak) yang Terhubung ke Orang Tua
        Student::create([
            'user_id' => $ortu->id,
            'nis' => '10123001',
            'nama' => 'Arsyan Ahmad',
            'tanggal_lahir' => '2010-05-12',
        ]);
    }
}