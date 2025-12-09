<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Pustakawan Ganteng',
            'email' => 'admin@library.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // Data Buku Dummy yang Menarik
        DB::table('books')->insert([
            [
                'judul' => 'Harry Potter',
                'penulis' => 'J.K. Rowling',
                'kategori' => 'Fantasi',
                'tahun' => 2001,
                'stok' => 5,
                'cover_url' => 'https://images.unsplash.com/photo-1618666012174-83b441c0bc76?auto=format&fit=crop&w=200&q=80'
            ],
            [
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'kategori' => 'Self Improvement',
                'tahun' => 2018,
                'stok' => 12,
                'cover_url' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=200&q=80'
            ],
            [
                'judul' => 'Rich Dad Poor Dad',
                'penulis' => 'Robert Kiyosaki',
                'kategori' => 'Bisnis',
                'tahun' => 1997,
                'stok' => 8,
                'cover_url' => 'https://images.unsplash.com/photo-1554494583-c4e1649bfe71?auto=format&fit=crop&w=200&q=80'
            ]
        ]);
    }
}