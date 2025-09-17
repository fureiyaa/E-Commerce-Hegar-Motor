<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Member;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

    User::create([
        'name'=>'Administrator 1',
        'email'=>'administrator1@gmail.com',
        'level'=> 'admin',
        'password'=> bcrypt('12345')
    ]);
    User::create([
        'name'=>'member1',
        'email'=>'member1@gmail.com',
        'level'=> 'member',
        'password'=> bcrypt('12345')
    ]);
    User::create([
        'name'=>'member2',
        'email'=>'member2@gmail.com',
        'level'=> 'member',
        'password'=> bcrypt('12345')
    ]);
    Member::create([
        'name' => 'member1',
        'address' => 'Singaparna',
        'number' => '083116547901',
        'image' => '',
        'users_id' => 1,
    ]);
    Member::create([
        'name' => 'member2',
        'address' => 'Singaparna',
        'number' => '083116547902',
        'image' => '',
        'users_id' => 2,
    ]);
    Category::create([
        'name' => 'Kaki-kaki',
        'image' => 'ban.jpg',
    ]);
    Category::create([
        'name' => 'Transmisi',
        'image' => 'cvt.jpg',
    ]);
    Category::create([
        'name' => 'Suspensi',
        'image' => 'shock.jpg'
    ]);
    Category::create([
        'name' => 'Perawatan',
        'image' => 'oli.jpg'
    ]);
    Category::create([
        'name' => 'Kelistrikan',
        'image' => 'aki.jpg'
    ]);
    Category::create([
        'name' => 'Aksesoris',
        'image' => 'spion.jpg'
    ]);

    Product::create([
        'name' => 'VELG VROSSI',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'velg.jpg',
        'categories_id' => '1'
    ]);
    Product::create([
        'name' => 'BAN MOTOR',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'banhegar.jpg',
        'categories_id' => '1'
    ]);
    Product::create([
        'name' => 'BAN MOTOR',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'kaliperhegar.jpg',
        'categories_id' => '1'
    ]);
    Product::create([
        'name' => 'BAN MOTOR',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'rem.jpg',
        'categories_id' => '1'
    ]);
    Product::create([
        'name' => 'ROLLER BRT',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'roler1.jpg',
        'categories_id' => '2'
    ]);
    Product::create([
        'name' => 'SHOCK BREAKER',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'shockhegar.jpg',
        'categories_id' => '3'
    ]);
    Product::create([
        'name' => 'OLI MOTOR',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'olihegar.jpg',
        'categories_id' => '4'
    ]);
    Product::create([
        'name' => 'LAMPU RX KING',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'lampuhegar.jpg',
        'categories_id' => '5'
    ]);
    Product::create([
        'name' => 'AKI MOTOR',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'akihegar.jpg',
        'categories_id' => '5'
    ]);
    Product::create([
        'name' => 'GEMBOK',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'gembokhegar.jpg',
        'categories_id' => '6'
    ]);
    Product::create([
        'name' => 'STEP',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'stephegar.jpg',
        'categories_id' => '6'
    ]);
    Product::create([
        'name' => 'KNALPOT',
        'price' => 49000,
        'description' => 'Salah satu varian yang terbuat dari coklat',
        'image' => 'knalpothegar.jpg',
        'categories_id' => '6'
    ]);
    }
}
