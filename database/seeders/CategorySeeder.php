<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{

    public function run(): void
    {
        $categories = json_decode(file_get_contents("https://fakestoreapi.com/products/categories"), true);

        $data = [];
        foreach ($categories as $categoryName) {
            $data[] = [
                'name_category' => $categoryName,
            ];
        }

        // Массовая вставка
        DB::table('categories')->insert($data);
    }
}
