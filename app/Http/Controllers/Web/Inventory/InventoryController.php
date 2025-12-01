<?php

namespace App\Http\Controllers\Web\Inventory;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::with('product');
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('productname', 'LIKE', '%' . $search . '%');
            })->orWhere('sku', 'LIKE', '%' . $search . '%');
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pagination with 10 items per page
        $inventories = $query->paginate(10);
        
        return view('inventory.inventory-table', [
            'inventories' => $inventories,
            'search' => $request->search ?? '',
            'status' => $request->status ?? ''
        ]);
    }

    public function create()
    {
         $products = Product::all(); 
        return view('inventory.inventory-create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'sku' => 'required|unique:inventories,sku',
            'stock_level' => 'required|integer',
        ]);

        $inventory = Inventory::create($request->all());
        NotificationHelper::sendToAll(
            'New Inventory Added',
            'A new inventory entry with SKU "' . $inventory->sku . '" has been added to the system.',
            'high',
            'admin'
        );

        return redirect()->route('inventory.table')
            ->with('success', 'Inventory added successfully');
    }

    public function edit($id)
    {
        $inventory = Inventory::findOrFail($id);
        return view('inventory.inventory-edit', compact('inventory'));
    }

    public function update(Request $request, $id)
    {
        $inventory = Inventory::findOrFail($id);

        $request->validate([
            'sku' => 'required|unique:inventories,sku,' . $inventory->id,
            'stock_level' => 'required|integer',
        ]);

        $inventory->update($request->all());

        return redirect()->route('inventory.table')
            ->with('success', 'Inventory updated successfully');
    }

    public function destroy($id)
    {
        Inventory::findOrFail($id)->delete();

        return redirect()->route('inventory.table')
            ->with('success', 'Inventory deleted successfully');
    }
    public function view($id)
{
    $inventory = Inventory::findOrFail($id);
    return view('inventory.inventory-view', compact('inventory'));
}
}