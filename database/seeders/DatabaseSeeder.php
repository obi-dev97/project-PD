<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@matcha.local',
            'password' => Hash::make('admin123'),
        ]);

        Article::create([
            'title' => 'Matcha Latte Musim Semi',
            'description' => 'Kopi matcha dengan krim kacang almond dan sirup vanila kini hadir dalam menu spesial, cocok untuk menyambut suasana musim semi dengan rasa lembut dan menenangkan.',
            'image_url' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80',
        ]);

        Article::create([
            'title' => 'Tren Dessert Matcha',
            'description' => 'Pudding matcha, es krim kastanye, dan brownies matcha menjadi favorit baru pecinta rasa hijau yang lembut dan penuh dengan nutrisi alami dari biji matcha pilihan.',
            'image_url' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80',
        ]);

        Article::create([
            'title' => 'Matcha di Dunia Kopi',
            'description' => 'Dari Jepang sampai Jakarta, matcha kini makin populer sebagai bahan minuman dan makanan dengan nutrisi alami yang kaya akan antioksidan dan memberikan energi positif.',
            'image_url' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=600&q=80',
        ]);
    }
}
