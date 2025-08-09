<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product; // Pastikan Model Product di-import

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // === Produk Kategori Pria (category_id = 1) ===

        Product::create([
            'category_id' => 1, // Menambahkan ID kategori
            'name' => 'T-Shirt Goplay Outside',
            'price' => 150000,
            'image' => 'asset/img/T-Shirt Goplay Outside.png', // Path gambar disesuaikan
            'description' => 'T-shirt 1811 yang memiliki bahan baju yang lembut dan nyaman untuk dipakai kemana saja.'
        ]);

        Product::create([
            'category_id' => 1, // Menambahkan ID kategori
            'name' => 'T-shirt good code',
            'price' => 200000,
            'image' => 'asset/img/T-Shirt good code.png',
            'description' => 'T-shirt 1811 yang memiliki bahan baju yang lembut dan nyaman untuk dipakai kemana saja.'
        ]);

        Product::create([
            'category_id' => 1, // Menambahkan ID kategori
            'name' => 'T-Shirt Evergreens',
            'price' => 180000,
            'image' => 'asset/img/T-Shirt Evergreens.png', // Path gambar disesuaikan
            'description' => 'T-shirt 1811 yang memiliki bahan baju yang lembut dan nyaman untuk dipakai kemana saja.'
        ]);


        // === Produk Kategori Wanita (category_id = 2) ===

        Product::create([
            'category_id' => 2, // Menambahkan ID kategori
            'name' => 'T-Shirt Most of My Friends',
            'price' => 130000,
            'image' => 'asset/img/T-Shirt Most of My Friends.png',
            'description' => 'T-shirt 1811 yang memiliki bahan baju yang lembut dan nyaman untuk dipakai kemana saja.'
        ]);

        Product::create([
            'category_id' => 2, // Menambahkan ID kategori
            'name' => 'T-Shirt Tell Your Cat',
            'price' => 200000,
            'image' => 'asset/img/T-Shirt Tell Your Cat.png',
            'description' => 'T-shirt 1811 yang memiliki bahan baju yang lembut dan nyaman untuk dipakai kemana saja.'
        ]);

        Product::create([
            'category_id' => 2, // Menambahkan ID kategori
            'name' => 'T-Shirt Coffee Saves Lives',
            'price' => 180000,
            'image' => 'asset/img/T-Shirt Coffee Saves Lives.png',
            'description' => 'T-shirt 1811 yang memiliki bahan baju yang lembut dan nyaman untuk dipakai kemana saja.'
        ]);
    }
}