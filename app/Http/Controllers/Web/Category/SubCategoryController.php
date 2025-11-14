<?php

namespace App\Http\Controllers\Web\Category;
use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use App\Models\MainCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubCategoryController extends Controller
{
    // Show all subcategories
    public function index()
    {
        $subcategories = SubCategory::with('mainCategory')->get();
        return view('category.subcategory', compact('subcategories'));
    }

    // Show create form
    public function create()
    {
        $maincategories = MainCategory::all();
        return view('category.subcategory_create', compact('maincategories'));
    }

    // Store a new subcategory
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'main_category_id' => 'required|exists:main_categories,id',
        ]);

        SubCategory::create([
            'main_category_id' => $request->main_category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('subcategory.index')->with('success', 'Sub Category added successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $sub = SubCategory::findOrFail($id);
        $maincategories = MainCategory::all();
        return view('category.subcategory_edit', compact('sub', 'maincategories'));
    }

    // Update existing subcategory
    public function update(Request $request, $id)
    {
        $sub = SubCategory::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'main_category_id' => 'required|exists:main_categories,id',
        ]);

        $sub->update([
            'main_category_id' => $request->main_category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()->route('subcategory.index')->with('success', 'Sub Category updated successfully');
    }
    //Status change
    public function toggleStatus($id)
   {
    $sub = SubCategory::findOrFail($id);
    $sub->status = $sub->status === 'active' ? 'inactive' : 'active';
    $sub->save();

    return back()->with('success', 'Status updated successfully');
   }


    // Delete subcategory
    public function destroy($id)
    {
        SubCategory::destroy($id);
        return back()->with('success', 'Sub Category deleted successfully');
    }
    public function SubtoggleStatus($id)
    {
        $sub =SubCategory ::findOrFail($id);

        // Flip 1 → 0 or 0 → 1
        $sub->status = $sub->status == 'active' ? 'inactive' : 'active';
        $sub->save();
        return redirect()->route('subcategory.index')
            ->with('success', 'Sub Category status updated successfully!');
    }
}
