<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'IrsaRama',
            'email' => 'admin@gmail.com',
            'jabatan' => 'Admin',
            'password' => Hash::make('123456789'),
            'is_tugas' => false,
            
        ]);

        User::create([
            'nama' => 'Isa',
            'email' => 'isa@gmail.com',
            'jabatan' => 'Karyawan',
            'password' => Hash::make('123456789'),
            'is_tugas' => false,
            
        ]);

        User::create([
            'nama' => 'Usa',
            'email' => 'usa@gmail.com',
            'jabatan' => 'Karyawan',
            'password' => Hash::make('123456789'),
            'is_tugas' => false,
            
        ]);

        User::create([
            'nama' => 'Asa',
            'email' => 'asa@gmail.com',
            'jabatan' => 'Karyawan',
            'password' => Hash::make('123456789'),
            'is_tugas' => false,
            
        ]);
    }
}
