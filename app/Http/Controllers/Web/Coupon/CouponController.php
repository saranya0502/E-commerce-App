<?php

namespace App\Http\Controllers\Web\Coupon;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class CouponController extends Controller
{
    public function create()
    {
        return view('coupon.coupon-create');
    }
    // Store new coupon
    public function store(Request $request)
    {
        // Defensive check: if the coupons table is missing, return helpful message
        if (! Schema::hasTable('coupons')) {
            return back()->withErrors(['migration' => 'Database table `coupons` not found. Run `php artisan migrate` to create it.']);
        }
        $request->validate([
            'code' => 'required|unique:coupons,code',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_amount' => 'required|numeric|min:0',
            'max_discount' => 'required|numeric|min:0',
            'usage_limit' => 'required|integer|min:0',
            'per_user_limit' => 'required|integer|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
           
        ]);

        Coupon::create(array_merge(
            $request->only([
                'code','description','type','value','min_amount','max_discount','usage_limit','per_user_limit','start_date','end_date','status'
            ]),
            ['created_by' => Auth::id()]
        ));

       return redirect()->route('coupon.table')->with('success', 'Coupon created successfully!');
    }

    public function toggleStatus($id)
    {
     $coupon = Coupon::findOrFail($id);

     // Toggle 1 ↔ 0
     $coupon->status = $coupon->status == 1 ? 0 : 1;
     $coupon->save();
     return redirect()->route('coupon.table')->with('success', 'Coupon status updated successfully!');

    }   

    public function view($id)
    {
     $coupon = Coupon::findOrFail($id);

    return view('coupon.coupon-view', compact('coupon'));
    }

    public function delete($id)
    {
     // Find and delete the customer directly
    Coupon::destroy($id); // This deletes the customer by ID
    return redirect()->route('coupon.table')->with('success', 'Coupon deleted successfully!');
    }
    public function table(Request $request)
    {
        $query = Coupon::latest();
         
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('code', 'LIKE', '%' . $search . '%')
                  ->orWhere('description', 'LIKE', '%' . $search . '%');
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pagination with 10 items per page
        $coupons = $query->paginate(10);

        // Send to view with correct variable name
        return view('coupon.coupon-table', [
            'coupons' => $coupons,
            'search' => $request->search ?? '',
            'status' => $request->status ?? ''
        ]);
    }

    // CouponController.php



    public function edit($id)
    {
    $coupon = Coupon::findOrFail($id);
    return view('coupon.coupon-edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
    // Backend validation
    $request->validate([
        'code' => 'required|string|max:255',
        'type' => 'required|in:percentage,fixed',
        'value' => 'required|numeric|min:0',
        'usage_limit' => 'nullable|integer|min:0',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
    ]);

    $coupon = Coupon::findOrFail($id);

    $coupon->update([
        'code' => $request->code,
        'description' => $request->description,
        'type' => $request->type,
        'value' => $request->value,
        'min_amount' => $request->min_amount,
        'max_discount' => $request->max_discount,
        'usage_limit' => $request->usage_limit,
        'per_user_limit' => $request->per_user_limit,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
    ]);

    return redirect()->route('coupon.table')->with('success', 'Coupon updated successfully!');
    }
}