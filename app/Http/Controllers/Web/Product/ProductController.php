<?php

namespace App\Http\Controllers\Web\Product;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\MainCategory;
use App\Models\SubCategory;
use App\Models\ChildCategory;
use App\Models\User;

class ProductController extends Controller
{
    /* ================================
          DASHBOARD PAGE
    =================================*/
    public function index()
    {
        return view('index');
    }

    /* ================================
          PRODUCT TABLE VIEW
    =================================*/

    public function table(Request $request)
    {
        $query = Product::with(['maincategory', 'subcategory', 'childcategory'])->latest();
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('productname', 'LIKE', '%' . $search . '%')
                  ->orWhere('sku', 'LIKE', '%' . $search . '%')
                  ->orWhere('price', 'LIKE', '%' . $search . '%');
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pagination with 10 items per page
        $products = $query->paginate(10);

        return view('product.product-table', [
            'products' => $products,
            'search' => $request->search ?? '',
            'status' => $request->status ?? ''
        ]);
    }

    // =======================
    // CREATE FORM
    // =======================
    public function create()
    {
        $categories = MainCategory::all();
        $subcategories = SubCategory::all();
        $childcategories = ChildCategory::all();
        $admins = User::where('role', 'admin')->get();

        return view('product.product-create', compact('categories', 'subcategories', 'childcategories', 'admins'));
    }

    // =======================
    // STORE PRODUCT
    // =======================
    public function store(Request $request)
{
    $request->validate([
        'productname' => 'required',
        'slug' => 'required|unique:products,slug',
        'sku' => 'required',
        'price' => 'required|numeric',
    ]);

    $data = $request->all();

    // Fix Admin ID
    $data['admin_id'] = auth()->id();   // OR $request->admin_id

    // Slug Auto Generate
    if (!$request->slug) {
        $data['slug'] = Str::slug($request->productname);
    }

    // Image Upload
    if ($request->hasFile('productimage')) {
        $imageName = time() . '.' . $request->productimage->extension();
        $request->productimage->move(public_path('uploads/products'), $imageName);
        $data['productimage'] = $imageName;
    }

    // Nullable fields
    $data['subcategory_id'] = $request->subcategory_id ?: null;
    $data['childcategory_id'] = $request->childcategory_id ?: null;

    $product = Product::create($data);

    NotificationHelper::sendToAll(
        'New Product Added',
        'A new product "' . $product->productname . '" has been added to the system.',
        'high',
        'admin'
    );

    return redirect()->route('product.table')->with('success', 'Product created successfully and notification sent!');
}


    // =======================
    // EDIT PRODUCT
    // =======================
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = MainCategory::all();
        $subcategories = SubCategory::all();
        $childcategories = ChildCategory::all();

        return view('product.product-edit', compact('product', 'categories', 'subcategories', 'childcategories'));
    }

    // =======================
    // UPDATE PRODUCT
    // =======================
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'productname' => 'required',
            'slug' => 'required|unique:products,slug,' . $product->id,
            'price' => 'required|numeric',
        ]);

        $data = $request->all();

        // Auto slug if needed
        $data['slug'] = $request->slug ?: Str::slug($request->productname);

        // Image Upload (replace old)
        if ($request->hasFile('productimage')) {

            // delete old image
            if ($product->productimage && file_exists(public_path('uploads/products/' . $product->productimage))) {
                unlink(public_path('uploads/products/' . $product->productimage));
            }

            $imageName = time() . '.' . $request->productimage->extension();
            $request->productimage->move(public_path('uploads/products'), $imageName);
            $data['productimage'] = $imageName;
        }

        // Set null if no selection
        $data['subcategory_id'] = $request->subcategory_id ?: null;
        $data['childcategory_id'] = $request->childcategory_id ?: null;

        $product->update($data);

        return redirect()->route('product.table')->with('success', 'Product updated successfully!');
    }

    // =======================
    // DELETE PRODUCT
    // =======================
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // delete image
        if ($product->productimage && file_exists(public_path('uploads/products/' . $product->productimage))) {
            unlink(public_path('uploads/products/' . $product->productimage));
        }

        $product->delete();

        return redirect()->route('product.table')->with('success', 'Product deleted successfully!');
    }
   public function toggleStatus($id)
{
    $product = Product::findOrFail($id);

    // Toggle 1 ↔ 0
    $product->status = $product->status == 1 ? 0 : 1;
    $product->save();

    return redirect()->route('product.table')
        ->with('success', 'Product status updated successfully!');
}
    // =======================
    // VIEW PRODUCT DETAILS
    // =======================
public function view($id)
{
    $product = Product::with(['maincategory', 'subcategory', 'childcategory'])->findOrFail($id);

    return view('product.product-view', compact('product'));
}

}
