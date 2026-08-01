<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategory = $request->get('category_id');

        // Mengambil query produk beserta relasi kategorinya
        $productsQuery = Product::with('category');

        // Jika user memilih filter kategori
        if ($selectedCategory) {
            $productsQuery->where('category_id', $selectedCategory);
        }

        // Pagination 12 item per halaman
        $products = $productsQuery->paginate(12)->withQueryString();

        // Ambil semua kategori untuk isi dropdown filter
        $categories = Category::all();

        return view('products.index', compact('products', 'categories', 'selectedCategory'));
    }
}