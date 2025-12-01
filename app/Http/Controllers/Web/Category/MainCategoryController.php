<?php

namespace App\Http\Controllers\Web\Category;

use App\Http\Controllers\Controller;
use App\Models\MainCategory;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MainCategoryController extends Controller
{
    // Show all main categories
    public function index(Request $request)
    {
        $query = MainCategory::query();
         
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('slug', 'LIKE', '%' . $search . '%');
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pagination with 10 items per page
        $maincategories = $query->paginate(10);

        return view('category.maincategory', [
            'maincategories' => $maincategories,
            'search' => $request->search ?? '',
            'status' => $request->status ?? ''
        ]);
    }

    // Show create form
    public function create()
    {
        return view('category.maincategory-create');
    }

    // Store new main category
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'required|string|max:255|unique:main_categories,slug',
            'status' => 'required|in:active,inactive',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/maincategory'), $imageName);
            $imagePath = 'uploads/maincategory/' . $imageName;
        }

        $category = MainCategory::create([
            'name'   => $request->name,
            'slug'   => $request->slug,
            'status' => $request->status,
            'image'  => $imagePath,
        ]);

        NotificationHelper::sendToAll(
            'New Main Category Added',
            'A new main category "' . $category->name . '" has been added.',
            'high',
            'admin'
        );

        return redirect()->route('maincategory.index')
                         ->with('success', 'Main Category created successfully');
    }

    // Show edit
    public function edit($id)
    {
        $main = MainCategory::findOrFail($id);
        return view('category.maincategory-edit', compact('main'));
    }

    public function update(Request $request, $id)
    {
        $main = MainCategory::findOrFail($id);

        $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'required|string|max:255|unique:main_categories,slug,' . $id,
            'status' => 'required|in:active,inactive',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $main->image;

        if ($request->hasFile('image')) {
            if ($main->image && file_exists(public_path($main->image))) {
                unlink(public_path($main->image));
            }
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/maincategory'), $imageName);
            $imagePath = 'uploads/maincategory/' . $imageName;
        }

        $main->update([
            'name'   => $request->name,
            'slug'   => $request->slug, // use input slug
            'status' => $request->status,
            'image'  => $imagePath,
        ]);

        return redirect()->route('maincategory.index')
                         ->with('success', 'Main Category updated successfully');
    }

    public function destroy($id)
    {
        $main = MainCategory::findOrFail($id);

        if ($main->image && file_exists(public_path($main->image))) {
            unlink(public_path($main->image));
        }

        $main->delete();

        return redirect()->route('maincategory.index')
                         ->with('success', 'Main Category deleted successfully');
    }
}
