<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function home(Request $request)
    {
        $categories = Category::all();
        $categorySlug = $request->query('category');
        
        $productsQuery = Product::query();

        if ($categorySlug) {
            $productsQuery->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        $products = $productsQuery->get();

        // PERUBAHAN DI SINI: tambahkan 'users.'
        // Ini memberitahu Laravel untuk mencari file di: /resources/views/users/home.blade.php
        return view('users.home', [
            'products' => $products,
            'categories' => $categories,
            'currentCategorySlug' => $categorySlug
        ]);
    }

    public function shop(Request $request)
    {
        $categories = Category::all();
        $categorySlug = $request->query('category');
        $searchQuery = $request->query('search');
        
        $productsQuery = Product::with('category');

        if ($categorySlug) {
            $productsQuery->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        if ($searchQuery) {
            $productsQuery->where(function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                      ->orWhereHas('category', function ($categoryQuery) use ($searchQuery) {
                          $categoryQuery->where('name', 'LIKE', '%' . $searchQuery . '%');
                      });
            });
        }

        $products = $productsQuery->get();

        // PERUBAHAN DI SINI: tambahkan 'users.'
        // Ini memberitahu Laravel untuk mencari file di: /resources/views/users/shop.blade.php
        return view('users.shop', [
            'products' => $products,
            'categories' => $categories,
            'currentCategorySlug' => $categorySlug,
            'searchQuery' => $searchQuery
        ]);
    }

    public function show(Product $product)
    {
        // PERUBAHAN DI SINI: tambahkan 'users.'
        // Ini memberitahu Laravel untuk mencari file di: /resources/views/users/product-detail.blade.php
        return view('users.product-detail', ['product' => $product]);
    }
}