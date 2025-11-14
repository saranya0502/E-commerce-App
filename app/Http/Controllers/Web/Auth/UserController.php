<?php
namespace App\Http\Controllers\Web\Auth;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Show the edit profile form
    public function editProfile()
    {
        $user = Auth::user(); // get the logged-in user
        return view('auth.edit-profile', compact('user'));
    }

    // Update profile
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|string',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->role = $request->role;

        if($request->password) {
            $user->password = bcrypt($request->password);
        }
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');           // Fixed syntax
            $filename = time().'_'.$file->getClientOriginalName(); // Unique filename
            $file->move(public_path('uploads/profile'), $filename); // Move to folder
            $user->profile_image = $filename;                   // Save filename in DB
        }
        

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

}