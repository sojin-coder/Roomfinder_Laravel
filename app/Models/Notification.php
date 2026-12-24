<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'room_id', 'type', 'title', 'message', 'is_read'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Helper: បង្កើត notification សម្រាប់ Admin ទាំងអស់
    public static function notifyAdmins($type, $title, $message, $roomId = null)
    {
        $admins = User::where('role', 'admin')->pluck('id');
        foreach ($admins as $adminId) {
            self::create([
                'user_id' => $adminId,
                'room_id' => $roomId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
            ]);
        }
    }
}