<?php

namespace Database\Seeders;

use App\Models\Product;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'sokchheng',
            'email' => 'sokchheng@gmail.com',
            // 'password' => bcrypt('12345678')
        ]);


        Product::create(
            [
                'name' => 'MOBILE LEGENDS ACCOUNT',
                'description' => 'MOBILE LEGENDS ACCOUNT ( 300+ skins )',
                'price' => 2000.00,
                'image' => 'https://cdn-offer-photos.zeusx.com/8e1cf15b-bdfa-4892-8946-272b2256053b.jpg',
            ],
        );

        Product::create(
            [
                'name' => 'PUBG MOBILE ACCOUNT',
                'description' => 'PUBG MOBILE ACCOUNT FOR SALE',
                'price' => 3000.00,
                'image' => 'https://i.ebayimg.com/images/g/KikAAOSwFmVnmeiB/s-l1200.png',
            ],
        );


    }
}
