<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Category::create(['contact' => '商品のお届けについて']);
        Category::create(['contact' => '商品の交換について']);
        Category::create(['contact' => '商品トラブル']);
        Category::create(['contact' => 'ショップへのお問い合わせ']);
        Category::create(['contact' => 'その他']);
    }
}
