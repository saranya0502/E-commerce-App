<?php

namespace App\Http\Controllers\Web\Notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // =====================
    // Normal User Index
    // =====================
   public function index(Request $request)
{
    $query = Notification::with(['recipients'])->orderBy('id', 'desc');
    
    // Search functionality
    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('title', 'LIKE', '%' . $search . '%')
              ->orWhere('message', 'LIKE', '%' . $search . '%')
              ->orWhere('type', 'LIKE', '%' . $search . '%');
    }

    // Filter by status
    if ($request->has('status') && $request->status != '') {
        $query->where('status', $request->status);
    }

    // Pagination with 10 items per page
    $notifications = $query->paginate(10);

    return view('notifications.notifications-table', [
        'notifications' => $notifications,
        'search' => $request->search ?? '',
        'status' => $request->status ?? ''
    ]);
}

    // =====================
    // Admin Notifications Index
    // =====================
    public function adminIndex(Request $request)
    {
        // Only show admin type notifications
        $query = Notification::where('type', 'admin')
            ->with('recipients')
            ->latest();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'LIKE', '%' . $search . '%')
                  ->orWhere('message', 'LIKE', '%' . $search . '%')
                  ->orWhere('type', 'LIKE', '%' . $search . '%');
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Pagination with 10 items per page
        $notifications = $query->paginate(10);

        return view('notifications.notifications-admin', [
            'notifications' => $notifications,
            'search' => $request->search ?? '',
            'status' => $request->status ?? ''
        ]);
    }

    // Alias for adminIndex to match route name
    public function adminNotifications(Request $request)
    {
        return $this->adminIndex($request);
    }

    // =====================
    // Create Form (admin)
    // =====================
    public function create()
    {
        $admins = User::whereIn('role', ['admin', 'superadmin', 'manager', 'staff'])->get();
       // Customers from customers table
        $customers = Customer::select('id', 'username as name', 'email')->get();
   
        // If no customers, show all non-admin users
        if ($customers->isEmpty()) {
            $customers = User::whereNotIn('role', ['superadmin'])->get();
        }
        return view('notifications.notifications-create', compact('admins', 'customers'));
    }

    // =====================
    // Store Notification
    // =====================
   public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string',
        'message' => 'required|string',
        'type' => 'required|in:normal,high,admin',
        'role' => 'required|string',
    ]);

    $fromRole = Auth::user()->role === 'customer' ? 'customer' : 'admin';

    $notification = Notification::create([
        'title' => $request->title,
        'message' => $request->message,
        'type' => $request->type,
        'from_id' => Auth::id(),
        'from_role' => $fromRole,
        'ref_id' => $request->ref_id ?? null,
        'extra_data' => $request->extra_data ? json_encode($request->extra_data) : null,
    ]);

    $users = [];
if ($request->role === 'customer' && !empty($request->user_id)) {
    // user_id should be array of selected customer IDs
    foreach ($request->user_id as $cid) {
        $customer = Customer::find($cid);
        if ($customer) {
            $users[] = [
                'id' => $customer->id,
                'name' => $customer->username,
                'email' => $customer->email,
                'status' => 'unread',
                'read_at' => null,
            ];
        }
    }
}
 else {
        // For admins/managers/staff, fetch from users table
        if (!empty($request->user_id)) {
            foreach ($request->user_id as $uid) {
                $user = User::find($uid);
                if ($user) {
                    $users[] = [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'status' => 'unread',
                        'read_at' => null,
                    ];
                }
            }
        }
    }

    if (!empty($users)) {
        NotificationUser::create([
            'notification_id' => $notification->id,
            'users' => $users,
            'role' => $request->role,
        ]);
    }

    return redirect()->route('notifications.table')->with('success', 'Notification created successfully.');
}

    // =====================
    // Edit Form (admin)
    // =====================
    public function edit(Notification $notification)
    {
        $admins = User::whereIn('role', ['admin', 'superadmin', 'manager', 'staff'])->get();
        $customers = User::whereIn('role', ['customer', 'user'])->get();
        if ($customers->isEmpty()) {
            $customers = User::whereNotIn('role', ['superadmin'])->get();
        }
        
        // Get selected users from notification_users
        $notifUser = NotificationUser::where('notification_id', $notification->id)->first();
        $recipients = [];
        if ($notifUser) {
            $users = $notifUser->users;
            if (is_string($users)) {
                $users = json_decode($users, true);
            }
            if (is_array($users)) {
                $recipients = collect($users)->pluck('id')->toArray();
            }
        }
        
        return view('notifications.notifications-edit', compact('notification', 'admins', 'customers', 'recipients'));
    }
    // =====================
    // Update Notification
    // =====================
    public function update(Request $request, Notification $notification)
    {
        $request->validate([
            'title' => 'required|string',
            'message' => 'required|string',
            'type' => 'required|in:normal,high,admin',
            'user_id' => 'required|array',
        ]);

        $notification->update([
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type,
            'ref_id' => $request->ref_id,
            'extra_data' => $request->extra_data ? json_encode($request->extra_data) : null,
        ]);

        // Build users array with user details
        $users = [];
        foreach ($request->user_id as $uid) {
            $user = User::find($uid);
            if ($user) {
                $users[] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'status' => 'unread',
                    'read_at' => null,
                ];
            }
        }

        // Delete old notification_user and insert new one
        NotificationUser::where('notification_id', $notification->id)->delete();
        if (!empty($users)) {
            NotificationUser::create([
                'notification_id' => $notification->id,
                'users' => $users,
                'role' => $request->role ?? 'customer',
            ]);
        }

        return redirect()->route('notifications.table')->with('success', 'Notification updated.');
    }

    // =====================
    // Delete Notification
    // =====================
    public function destroy(Notification $notification)
    {
        // Delete associated notification_users records first
        NotificationUser::where('notification_id', $notification->id)->delete();
        
        // Then delete the notification
        $notification->delete();
        
        return redirect()->route('notifications.table')->with('success', 'Notification deleted.');
    }

    // =====================
    // Mark as Read (AJAX)
    // =====================
    public function markAsRead(Request $request)
    {
        $id = $request->notification_user_id;
        $record = NotificationUser::find($id);
        if ($record) {
            // Update the users JSON array to mark current user as read
            $users = $record->users;
            if (is_string($users)) {
                $users = json_decode($users, true);
            }
            
            $userId = Auth::id();
            if (is_array($users)) {
                foreach ($users as &$user) {
                    if ($user['id'] == $userId) {
                        $user['status'] = 'read';
                        $user['read_at'] = now()->toDateTimeString();
                    }
                }
            }
            
            $record->update([
                'users' => $users,
            ]);
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error'], 404);
    }
    public function show($id)
    {
        // Fetch the notification along with the users it was sent to
        $notification = Notification::with('recipients')->findOrFail($id);

        // Pass to the view
        return view('notifications.notifications-view', compact('notification'));
    }


}
