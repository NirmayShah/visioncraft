<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\LensPackage;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductPageController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'variants'])->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
        }
        if ($request->filled('shape')) {
            $query->where('frame_shape', $request->string('shape'));
        }
        if ($request->filled('material')) {
            $query->where('material', $request->string('material'));
        }

        return view('pages.products.index', [
            'categories' => Category::where('is_active', true)->withCount('products')->get(),
            'products' => $query->orderByDesc('is_featured')->paginate(12)->withQueryString(),
            'activeCategory' => $request->input('category'),
        ]);
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'variants', 'reviews.user'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = Product::with(['category', 'variants'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('pages.products.show', [
            'product' => $product,
            'lensPackages' => LensPackage::where('is_active', true)->orderBy('price')->get(),
            'related' => $related,
        ]);
    }
}
