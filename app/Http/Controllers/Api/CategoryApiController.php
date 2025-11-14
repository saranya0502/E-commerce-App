<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MainCategory;
use App\Models\SubCategory;
use App\Models\ChildCategory;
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
}
