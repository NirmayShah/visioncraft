<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'frame_shape' => ['required', 'string', 'max:40'],
            'material' => ['required', 'string', 'max:40'],
            'gender' => ['required', 'in:men,women,unisex,kids'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'dimensions' => ['nullable', 'array'],
            'is_featured' => ['boolean'],
        ]);

        $product = Product::create([
            ...$data,
            'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(4)),
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'data' => $product], 201);
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'category_id' => ['sometimes', 'exists:categories,id'],
            'name' => ['sometimes', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'frame_shape' => ['sometimes', 'string', 'max:40'],
            'material' => ['sometimes', 'string', 'max:40'],
            'gender' => ['sometimes', 'in:men,women,unisex,kids'],
            'base_price' => ['sometimes', 'numeric', 'min:0'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $product->update($data);
        return response()->json(['success' => true, 'data' => $product->fresh()]);
    }

    public function destroy(int $id)
    {
        Product::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Product deleted.']);
    }
}
