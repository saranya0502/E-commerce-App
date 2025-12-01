<?php

namespace App\Helpers;

use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\User;

class NotificationHelper
{
    // ------------------------------------------------------
    // Create Notification record
    // ------------------------------------------------------
    public static function create(string $title, string $message, string $type = 'high', string $fromRole = 'admin', array $extra = [])
{
    return Notification::create([
        'title'     => $title,
        'message'   => $message,
        'type'      => $type,       // <-- REQUIRED
        'from_role' => $fromRole,
        'extra'     => $extra,
    ]);
}


    // ------------------------------------------------------
    // Attach users list (JSON) to notification_users table
    // ------------------------------------------------------
    public static function attachUsers(int $notificationId, $users, string $role = 'customer')
    {
        $userList = [];

        foreach ($users as $user) {
            $userList[] = [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ];
        }

        return NotificationUser::create([
            'notification_id' => $notificationId,
            'role'            => $role,
            'users'           => $userList,   // saved as JSON
        ]);
    }

    // ------------------------------------------------------
    // Send to single user
    // ------------------------------------------------------
   public static function sendToUser(int $userId, string $title, string $message, string $type = 'high', string $fromRole = 'admin', array $extra = [])
{
    $user = User::find($userId);
    if (!$user) return false;

    $notification = self::create($title, $message, $type, $fromRole, $extra);
    self::attachUsers($notification->id, [$user], $user->role ?? 'customer');

    return true;
}

    // ------------------------------------------------------
    // Send to all users of same role
    // ------------------------------------------------------
   public static function sendToRole(string $role, string $title, string $message, string $type = 'high', string $fromRole = 'admin', array $extra = [])
{
    $users = User::where('role', $role)->get();
    if ($users->isEmpty()) return false;

    $notification = self::create($title, $message, $type, $fromRole, $extra);
    self::attachUsers($notification->id, $users, $role);

    return true;
}

    // ------------------------------------------------------
    // Send to all users in the system
    // ------------------------------------------------------
public static function sendToAll(string $title, string $message, string $type = 'high', string $fromRole = 'admin', array $extra = [])
{
    $users = User::all();
    if ($users->isEmpty()) return false;

    $notification = self::create($title, $message, $type, $fromRole, $extra);
    self::attachUsers($notification->id, $users, 'all');

    return true;
}
}
