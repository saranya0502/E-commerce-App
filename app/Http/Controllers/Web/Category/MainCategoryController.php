<?php

namespace App\Http\Controllers\Web\Category;

use App\Http\Controllers\Controller;
use App\Models\MainCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MainCategoryController extends Controller
{
    // Show all main categories
    public function index()
    {
        $maincategories = MainCategory::all();
        return view('category.maincategory', compact('maincategories'));
    }

    // Show create form
    public function create()
    {
        return view('category.maincategory_create');
    }

    // Store new main category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|',
        ]);

        MainCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('maincategory.index')->with('success', 'Main Category created successfully');
    }

    // Show edit form
    public function edit($id)
    {
        $main = MainCategory::findOrFail($id);
        return view('category.maincategory_edit', compact('main'));
    }

    // Update existing category
    public function update(Request $request, $id)
    {
        $main = MainCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|',
        ]);

        $main->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status,
        ]);

        return redirect()->route('maincategory.index')->with('success', 'Main Category updated successfully');
    }
 

    // Delete category
    public function destroy($id)
    {
        MainCategory::destroy($id);
        return back()->with('success', 'Main Category deleted successfully');
    }
     public function toggleStatus($id)
    {
        $main =MainCategory ::findOrFail($id);

        // Flip 1 → 0 or 0 → 1
        $main->status = $main->status == 'active' ? 'inactive' : 'active';
        $main->save();

        return redirect()->route('maincategory.index')
            ->with('success', 'Main Category status updated successfully!');
    }
}
