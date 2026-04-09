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
    // Bikin Akun Teknisi (Admin)
    \App\Models\User::create([
        'name' => 'Mas Teknisi',
        'email' => 'teknisi@berl.com',
        'password' => bcrypt('password'), // Passwordnya: password
        'role' => 'teknisi',
    ]);

    // Bikin Akun Karyawan (User Biasa)
    \App\Models\User::create([
        'name' => 'Mba Admin Gudang',
        'email' => 'karyawan@berl.com',
        'password' => bcrypt('password'),
        'role' => 'karyawan',
    ]);
    
    // Bikin 1 Contoh Tiket Laporan
    \App\Models\Ticket::create([
        'user_id' => 2, // Punya si karyawan (ID 2)
        'judul_keluhan' => 'Printer Gudang Macet',
        'deskripsi' => 'Tinta mbeleber kemana-mana pas ngeprint resi.',
        'lokasi_ruangan' => 'Gudang Utama',
        'status' => 'pending',
        'prioritas' => 'penting',
    ]);
}
}
