<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\MainCategory;
use App\Models\SubCategory;
use App\Models\ChildCategory;

class ProductApiController extends Controller
{
    /**
     * Get all products
     */
   public function allProducts()
{
    $products = Product::with(['maincategory', 'subcategory', 'childcategory'])->get();

    return response()->json([
        'status' => true,
        'products' => $products
    ]);
}

public function productsByCategory(Request $request)
{
    $query = Product::with(['maincategory', 'subcategory', 'childcategory']);

    // Main Category filter
    if ($request->category_id) {
        $query->where('category_id', $request->category_id);
    }

    // Sub Category filter
    if ($request->subcategory_id) {
        $query->where('subcategory_id', $request->subcategory_id);
    }

    // Child Category filter
    if ($request->childcategory_id) {
        $query->where('childcategory_id', $request->childcategory_id);
    }

    $products = $query->get();

    return response()->json([
        'status' => true,
        'total' => $products->count(),
        'products' => $products
    ]);
}
public function singleProduct($id)
{
    $product = Product::with(['maincategory', 'subcategory', 'childcategory'])->find($id);

    if (!$product) {
        return response()->json([
            'status' => false,
            'message' => 'Product not found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'product' => $product
    ]);
}
public function featuredProducts()
{
    
    $products = Product::where('featured', true)
        ->with(['maincategory', 'subcategory', 'childcategory'])
        ->latest()
        ->get();

    return response()->json([
        'status' => true,
        'message' => 'Featured products list',
        'data' => $products
    ], 200);
}


}