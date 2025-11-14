<?php

namespace App\Http\Controllers\Web\Category;
use App\Http\Controllers\Controller;
use App\Models\ChildCategory;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChildCategoryController extends Controller
{
    // Show all child categories
    public function index()
    {
        $childcategories = ChildCategory::with('subCategory')->get();
        return view('category.childcategory', compact('childcategories'));
    }

    // Show create form
    public function create()
    {
        $subcategories = SubCategory::all();
        return view('category.childcategory_create', compact('subcategories'));
    }

    // Store new child category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'sub_category_id' => 'required|exists:sub_categories,id',
        ]);

        ChildCategory::create([
            'sub_category_id' => $request->sub_category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('childcategory.index')->with('success', 'Child Category added successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $child = ChildCategory::findOrFail($id);
        $subcategories = SubCategory::all();
        return view('category.childcategory_edit', compact('child', 'subcategories'));
    }

    // Update existing child category
    public function update(Request $request, $id)
    {
        $child = ChildCategory::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'sub_category_id' => 'required|exists:sub_categories,id',
        ]);

        $child->update([
            'sub_category_id' => $request->sub_category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()->route('childcategory.index')->with('success', 'Child Category updated successfully');
    }

    // Delete child category
    public function destroy($id)
    {
        ChildCategory::destroy($id);
        return back()->with('success', 'Child Category deleted successfully');
    }
      public function ChildtoggleStatus($id)
    {
        $sub =SubCategory ::findOrFail($id);

        // Flip 1 → 0 or 0 → 1
        $sub->status = $sub->status == 'active' ? 'inactive' : 'active';
        $sub->save();
        return redirect()->route('subcategory.index')
            ->with('success', 'Sub Category status updated successfully!');
    }
}
