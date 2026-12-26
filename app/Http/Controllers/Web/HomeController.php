<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'featuredProducts' => Product::with(['category', 'variants'])
                ->where('is_active', true)
                ->where('is_featured', true)
                ->take(4)
                ->get(),
        ]);
    }
}
