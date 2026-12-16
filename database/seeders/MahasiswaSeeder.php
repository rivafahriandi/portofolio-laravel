<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nim' => '2201001', 'nama' => 'Andi Pratama', 'email' =>
            'andi@example.com', 'jurusan' => 'Teknik Informatika', 'angkatan' => 2022],
            ['nim' => '2201002', 'nama' => 'Siti Rahma', 'email' =>
            'siti@example.com', 'jurusan' => 'Sistem Informasi', 'angkatan' => 2022],
            ['nim' => '2301001', 'nama' => 'Budi Santoso', 'email' =>
            'budi@example.com', 'jurusan' => 'Teknik Elektro', 'angkatan' => 2023],
            ['nim' => '2301002', 'nama' => 'Dewi Lestari', 'email' =>
            'dewi@example.com', 'jurusan' => 'Manajemen', 'angkatan' => 2023],
            ['nim' => '2401001', 'nama' => 'Rizky Ramadhan', 'email' =>
            'rizky@example.com', 'jurusan' => 'Teknik Informatika', 'angkatan' => 2024],
            ['nim' => '2401002', 'nama' => 'Maya Putri', 'email' =>
            'maya@example.com', 'jurusan' => 'Sistem Informasi', 'angkatan' => 2024],
        ];
        foreach ($data as $mhs) {
            Mahasiswa::create($mhs);
        }
    }
}
