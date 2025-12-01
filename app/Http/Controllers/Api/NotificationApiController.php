<?php

namespace App\Http\Controllers\Api;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;

class NotificationApiController extends Controller
{
    // ------------------------------------------------------
    // GET NOTIFICATIONS BY USER
    // ------------------------------------------------------
public function index($userId)
{
   
    $items = NotificationUser::with('notification')->get()->filter(function ($row) use ($userId) {
        $users = $row->users ?? [];
        if (!is_array($users)) {
            $users = json_decode($users, true) ?? [];
        }

        foreach ($users as $u) {
            if (isset($u['id']) && $u['id'] == $userId) return true;
        }

        return false;
    })->map(function ($row) {
        return [
            'id' => $row->id,
            'notification_id' => $row->notification_id,
            'users' => $row->users ?? [],
            'role' => $row->role ?? 'normal',
            'status' => $row->status ?? 'unread',
            'title' => $row->notification->title ?? null,
            'message' => $row->notification->message ?? null,
            'created_at' => optional($row->created_at)->format('Y-m-d H:i:s'),
        ];
    });

    return response()->json([
        'status' => true,
        'notifications' => $items
    ]);
}

    // ------------------------------------------------------
    // CREATE NOTIFICATION
    // ------------------------------------------------------
    public function store(Request $req)
    {
        $req->validate([
            'title' => 'required',
            'message' => 'required',
            'role' => 'nullable|string',
            'send_to' => 'required',          // all, user
            'user_id' => 'nullable|integer',
            'extra' => 'nullable|array'
        ]);

        // Create parent notification
        $notif = Notification::create([
            'title' => $req->title,
            'message' => $req->message,
            'from_role' => 'admin',
            'extra' => json_encode($req->extra ?? [])
        ]);

        // Send to all users
        if ($req->send_to === 'all') {
            $users = User::pluck('id');
            $userArray = $users->map(fn($id) => ['id' => $id, 'status' => 'unread'])->toArray();
            NotificationUser::create([
                'notification_id' => $notif->id,
                'users' => $userArray,
                'role' => $req->role ?? 'customer',
                'status' => 'unread'
            ]);
        }

        // Send to one user
        if ($req->send_to === 'user' && $req->user_id) {
            NotificationUser::create([
                'notification_id' => $notif->id,
                'users' => [['id' => $req->user_id, 'status' => 'unread']],
                'role' => $req->role ?? 'customer',
                'status' => 'unread'
            ]);
        }

        return response()->json(['status' => true, 'message' => 'Notification created']);
    }


    // ------------------------------------------------------
    // MARK AS READ
    // ------------------------------------------------------
    public function markRead($id)
    {
        $row = NotificationUser::find($id);

        if (!$row) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }

        $row->update(['status' => 'read']);

        return response()->json(['status' => true, 'message' => 'Marked as read']);
    }


    // ------------------------------------------------------
    // DELETE
    // ------------------------------------------------------
    public function destroy($id)
    {
        $row = NotificationUser::find($id);

        if (!$row) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }

        $row->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }
    // ------------------------------------------------------
// MARK ALL AS READ FOR A USER
// ------------------------------------------------------
public function markAllRead($userId)
{
    // Get all NotificationUser records containing this user
    $rows = NotificationUser::all()->filter(function ($row) use ($userId) {
        $users = $row->users ?? [];
        if (!is_array($users)) {
            $users = json_decode($users, true) ?? [];
        }
        foreach ($users as &$u) {
            if (isset($u['id']) && $u['id'] == $userId && ($u['status'] ?? 'unread') === 'unread') {
                $u['status'] = 'read'; // update the inner array
                return true;
            }
        }
        return false;
    });

    // Update each row in the DB
    foreach ($rows as $row) {
        $row->update(['users' => json_encode($row->users)]);
    }

    return response()->json(['status' => true, 'message' => 'All notifications marked as read']);
}

// ------------------------------------------------------
// GET UNREAD NOTIFICATIONS BY USER
// ------------------------------------------------------
public function unread($userId)
{
    $items = NotificationUser::with('notification')->get()->filter(function ($row) use ($userId) {
        $users = $row->users ?? [];
        if (!is_array($users)) {
            $users = json_decode($users, true) ?? [];
        }
        foreach ($users as $u) {
            if (isset($u['id'], $u['status']) && $u['id'] == $userId && $u['status'] === 'unread') {
                return true;
            }
        }
        return false;
    })->map(function ($row) {
        return [
            'id' => $row->id,
            'notification_id' => $row->notification_id,
            'users' => $row->users ?? [],
            'role' => $row->role ?? 'normal',
            'status' => $row->status ?? 'unread',
            'title' => $row->notification->title ?? null,
            'message' => $row->notification->message ?? null,
            'created_at' => optional($row->created_at)->format('Y-m-d H:i:s'),
        ];
    });

    return response()->json([
        'status' => true,
        'notifications' => $items
    ]);
}

public function getNotifications(Request $request)
{
    $type = $request->type; // 'customer' or 'admin'
    $id = $request->id;

    if ($type === 'customer') {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Customer not found'
            ], 404);
        }

        $notifications = NotificationUser::with('notification')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->filter(function ($n) use ($id) {
                $users = $n->users;

                // Handle both array of users or single user object
                if (isset($users['id'])) {
                    // Single user object
                    return $users['id'] == $id;
                } elseif (is_array($users)) {
                    // Multiple users
                    foreach ($users as $user) {
                        if (isset($user['id']) && $user['id'] == $id) {
                            return true;
                        }
                    }
                }
                return false;
            })
            ->values()
            ->map(function ($n) {
                return [
                    'notification_user_id' => $n->id,
                    'users' => $n->users,
                    'notification' => $n->notification,
                    'created_at' => $n->created_at,
                ];
            });

        return response()->json([
            'status' => true,
            'notifications' => $notifications
        ]);
    }

    if ($type === 'admin') {
        $notifications = NotificationUser::with('notification')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->map(function ($n) {
                return [
                    'notification_user_id' => $n->id,
                    'users' => $n->users,
                    'notification' => $n->notification,
                    'created_at' => $n->created_at,
                ];
            });

        return response()->json([
            'status' => true,
            'notifications' => $notifications
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'Invalid type'
    ], 400);
}
}