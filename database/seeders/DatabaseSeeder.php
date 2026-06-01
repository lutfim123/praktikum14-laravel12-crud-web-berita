<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin Utama
        $admin = User::updateOrCreate(
            ['email' => 'admin@berita.com'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Tanzil (Penulis)
        $tanzil = User::updateOrCreate(
            ['email' => 'tanzil@berita.com'],
            [
                'name' => 'Tanzil',
                'password' => Hash::make('password'),
            ]
        );

        // 3. Faisal (Penulis)
        $faisal = User::updateOrCreate(
            ['email' => 'faisal@berita.com'],
            [
                'name' => 'Faisal',
                'password' => Hash::make('password'),
            ]
        );

        // 4. Dummy Kategori
        $teknologi = Category::updateOrCreate(
            ['slug' => 'teknologi'],
            ['name' => 'Teknologi']
        );

        $olahraga = Category::updateOrCreate(
            ['slug' => 'olahraga'],
            ['name' => 'Olahraga']
        );

        $hiburan = Category::updateOrCreate(
            ['slug' => 'hiburan'],
            ['name' => 'Hiburan']
        );

        // 5. Dummy Berita (Articles)
        Article::updateOrCreate(
            ['slug' => 'peluncuran-teknologi-ai-terbaru'],
            [
                'user_id' => $admin->id,
                'category_id' => $teknologi->id,
                'title' => 'Peluncuran Teknologi AI Terbaru',
                'content' => 'Kecerdasan Buatan (AI) kini semakin berkembang pesat dengan diluncurkannya model pemrosesan bahasa alami terbaru yang lebih efisien dan akurat.',
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'kemenangan-dramatis-tim-nasional'],
            [
                'user_id' => $tanzil->id,
                'category_id' => $olahraga->id,
                'title' => 'Kemenangan Dramatis Tim Nasional',
                'content' => 'Tim nasional berhasil memenangkan pertandingan final secara dramatis dengan gol di menit-menit akhir babak perpanjangan waktu.',
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'konser-musik-terbesar-tahun-ini'],
            [
                'user_id' => $tanzil->id,
                'category_id' => $hiburan->id,
                'title' => 'Konser Musik Terbesar Tahun Ini',
                'content' => 'Ribuan penonton memadati stadion utama untuk menyaksikan penampilan grup musik legendaris dalam konser tur dunia mereka.',
            ]
        );
    }
}
