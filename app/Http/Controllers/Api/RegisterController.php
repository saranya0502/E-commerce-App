<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{

 public function customerRegister(Request $req)
    {
        // Validation
        $req->validate([
            'username' => ['required', 'string', 'unique:customers,username', 'regex:/^[a-zA-Z0-9._@+-]+$/'],
            'email' => 'required|email|unique:customers,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&#]/'
            ],
            'confirm_password' => ['required', 'same:password'],
            'mobilenumber' => 'required|digits:10|unique:customers,mobilenumber',
            'address' => 'required|string|max:255',
            'pin' => 'required|digits:6',
        ], [
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters long',
            'password.regex' => 'Password must contain uppercase, lowercase, number, and special character',
            'confirm_password.same' => 'Confirm password does not match',
            'username.unique' => 'Username already taken',
            'email.unique' => 'Email already exists',
            'mobilenumber.unique' => 'Mobile number already registered',
            'mobilenumber.digits' => 'Mobile number must be 10 digits',
            'pin.digits' => 'PIN code must be 6 digits',
        ]);

        // Save customer
        $user = Customer::create([
            'username' => $req->username,
            'email' => $req->email,
            'password' => Hash::make($req->password),
            'mobilenumber' => $req->mobilenumber,
            'address' => $req->address,
            'pin' => $req->pin,
            'dob' => $req->dob,
        ]);

        // Return JSON response
        return response()->json([
            'status' => true,
            'message' => 'User registered successfully!',
            'data' => $user
        ], 201);
    }

public function customer()
{
    $customers = Customer::get();

    return response()->json([
        'status' => true,
        'count' => $customers->count(),
        'data' => $customers
    ], 200);
}

public function deleteCustomer($id)
{
    $deleted = Customer::destroy($id);

    if (!$deleted) {
        return response()->json([
            'status' => false,
            'message' => 'Customer not found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'message' => 'Customer deleted successfully'
    ], 200);
}

public function toggleStatus($id)
{
    $customer = Customer::find($id);

    if (!$customer) {
        return response()->json([
            'status' => false,
            'message' => 'Customer not found'
        ], 404);
    }

    $customer->status = $customer->status == 1 ? 0 : 1;
    $customer->save();

    return response()->json([
        'status' => true,
        'message' => 'Customer status updated successfully',
        'new_status' => $customer->status
    ], 200);
}

public function customerView($id)
{
    $customer = Customer::find($id);

    if (!$customer) {
        return response()->json([
            'status' => false,
            'message' => 'Customer not found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data' => $customer
    ], 200);
}

public function login(Request $request)
{
    // Validate required fields to avoid null values (trim(null) causes TypeError on PHP 8+)
    $request->validate([
        'login' => 'required|string',
        'password' => 'required|string'
    ],[
        'login.required' => 'Login (email/username/mobile) is required',
        'password.required' => 'Password is required'
    ]);

    $login = trim((string) $request->input('login'));
    $password = trim((string) $request->input('password'));

    // Find customer by email, mobile or username
    $user = Customer::where('email', $login)
        ->orWhere('mobilenumber', $login)
        ->orWhere('username', $login)
        ->first();

    if (!$user) {
        return response()->json(['status' => false, 'message' => 'Customer not found'], 404);
    }

    // Password check
    if (!Hash::check($password, $user->password)) {
        return response()->json(['status' => false, 'message' => 'Invalid credentials'], 401);
    }

    // Token generate
    $token = $user->createToken('authToken')->plainTextToken;

    return response()->json([
        'status' => true,
        'token' => $token,
        'user'  => $user
    ], 200);
}

public function profileUpdate(Request $req)
{
    $req->validate([
        'username' => 'required',
        'email' => 'required|email',
        'mobilenumber' => 'required',
        'address' => 'required',
        'pin' => 'required',
        'gender' => 'required',
        'dob' => 'required|date',
        'city' => 'required',
        'state' => 'required',
        'country' => 'required',
        'profile_image' => 'required|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    // User ID pass panna body la
    $customer = \App\Models\Customer::find($req->user_id); 
    if (!$customer) {
        return response()->json(['success' => false, 'message' => 'User not found']);
    }

    if ($req->hasFile('profile_image')) {
        $imageName = time().'.'.$req->profile_image->extension();
        $req->profile_image->move(public_path('uploads/profile'), $imageName);
        $customer->profile_image = $imageName;
    }

    $customer->update($req->except(['profile_image','user_id']));

    return response()->json(['success' => true, 'message' => 'Profile updated successfully']);
}
// customer logout
public function logout(Request $request): JsonResponse
    {
        try {
            if ($request->user()) {
                $request->user()->currentAccessToken()->delete();
            }

            return response()->json([
                'status' => true,
                'message' => 'User logged out successfully.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}