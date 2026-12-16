<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat atau memperbarui akun Administrator
        $admin = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // Data artikel contoh
        $sampleArticles = [
            [
                'title' => 'Selamat Datang di Website Portofolio',
                'slug' => 'selamat-datang-di-website-portofolio',
                'content' => 'Ini adalah artikel pertama di website portofolio kami.',
                'status' => 'published',
                'published_at' => now(),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Tutorial Membuat Website dengan Laravel',
                'slug' => 'tutorial-membuat-website-dengan-laravel',
                'content' => 'Laravel adalah framework PHP yang populer untuk pengembangan web.',
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Mengenal Fitur-Fitur Laravel 13',
                'slug' => 'mengenal-fitur-fitur-laravel-13',
                'content' => 'Laravel menyediakan berbagai fitur untuk memudahkan pengembangan website.',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'user_id' => $admin->id,
            ],
        ];

        foreach ($sampleArticles as $articleData) {
            Article::firstOrCreate(
                ['slug' => $articleData['slug']],
                $articleData
            );
        }
    }
}
