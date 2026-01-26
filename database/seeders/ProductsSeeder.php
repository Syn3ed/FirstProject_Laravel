<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{

    public function run(): void
    {
        $categories = Category::all();

        $dataCategory = [];

        foreach ($categories as $category) {
            $dataCategory[$category->name_category] = [
                'id' => $category->id,
                'name_category' => $category->name_category
            ];
        }


        $products = json_decode(file_get_contents("https://fakestoreapi.com/products"), true);

        $data = [];
        foreach ($products as $product) {
            $data[] = [
                'url_image' => $product['image'],
                'title' => $product['title'],
                'price' => $product['price'],
                'id_category' =>  $dataCategory[$product['category']]['id'],
                'rate' => $product['rating']['rate'],
                'count' => $product['rating']['count']
            ];
        }

        DB::table('products')->insert($data);

    }
}
