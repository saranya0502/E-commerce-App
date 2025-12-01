<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MainCategory;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryApiController extends Controller
{
    
    // ✅ Get all main categories
    public function getMainCategory()
    {
        $mainCategory = MainCategory::where('status', 'active')
            ->select('id', 'name', 'slug')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($mainCategory);
    }


    // ✅ Get subcategories by main category id
    public function getSubCategory($main_id)
    {
        $subCategory = SubCategory::where('main_category_id', $main_id)
            ->where('status', 'active')
            ->select('id', 'name', 'slug', 'main_category_id')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($subCategory);
    }

    // ✅ Get child categories filtered by both main_id and sub_id
    public function getChildCategory($main_id, $sub_id)
    {
        $childCategory = ChildCategory::where('sub_category_id', $sub_id)
            ->whereHas('subCategory', function ($q) use ($main_id) {
                $q->where('main_category_id', $main_id);
            })
            ->where('status', 'active')
            ->select('id', 'name', 'slug', 'sub_category_id')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($childCategory);
    }

public function getCategoryProducts(Request $request)
{
    // 1️⃣ CHILD CATEGORY FILTER
    if ($request->has('child_category_id') && $request->child_category_id != '') {

        $products = Product::where('childcategory_id', $request->child_category_id)->get();

        return response()->json([
            'status' => true,
            'filter' => 'child_category',
            'products' => $products
        ]);
    }

    // 2️⃣ SUB CATEGORY FILTER
    if ($request->has('subcategory_id') && $request->subcategory_id != '') {

        $products = Product::where('subcategory_id', $request->subcategory_id)->get();

        return response()->json([
            'status' => true,
            'filter' => 'subcategory',
            'products' => $products
        ]);
    }

    // 3️⃣ MAIN CATEGORY FILTER
    if ($request->has('main_category_id') && $request->main_category_id != '') {

        $products = Product::where('category_id', $request->main_category_id)->get();

        return response()->json([
            'status' => true,
            'filter' => 'main_category',
            'products' => $products
        ]);
    }

    // 4️⃣ No filter → error response
    return response()->json([
        'status' => false,
        'message' => 'Send main_category_id OR subcategory_id OR child_category_id'
    ]);
}

}
