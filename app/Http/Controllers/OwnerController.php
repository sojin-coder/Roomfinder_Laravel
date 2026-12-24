<?php
namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
    // ================= DASHBOARD =================
    public function dashboard()
    {
        $rooms = auth()->user()->rooms()->with('images')->latest()->get();

        $stats = [
            'total' => $rooms->count(),
            'pending' => $rooms->where('approval_status', 'pending')->count(),
            'approved' => $rooms->where('approval_status', 'approved')->count(),
            'rejected' => $rooms->where('approval_status', 'rejected')->count(),
        ];

        return view('owner.dashboard', compact('rooms', 'stats'));
    }

    // ================= CREATE =================
    public function create()
    {
        return view('owner.create');
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|string|max:50',
            'water_price' => 'nullable|numeric|min:0',
            'electric_price' => 'nullable|string|max:100',
            'address' => 'required|string',
            'area' => 'nullable|string|max:100',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'wifi' => 'nullable|boolean',
            'parking' => 'nullable|boolean',
            'room_type' => 'nullable|in:single,shared',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $data['wifi'] = $request->boolean('wifi');
        $data['parking'] = $request->boolean('parking');
        $data['room_type'] = $request->input('room_type', 'single');

        $room = $request->user()->rooms()->create($data + [
            'approval_status' => 'pending',
            'status' => 'available',
        ]);

        // ✅ Database notification
        Notification::notifyAdmins(
            'room_created',
            '🏠 New room pending approval',
            "{$request->user()->name} created \"{$room->title}\" and needs approval.",
            $room->id
        );

        // ✅ Telegram notification
        $this->sendTelegram(
            "🏠 <b>New Room Pending Approval</b>\n" .
            "Title: {$room->title}\n" .
            "Owner: {$request->user()->name}\n" .
            "Price: \${$room->price}/mo\n" .
            "📍 {$room->address}"
        );

        return redirect()->route('owner.dashboard')->with('success', 'Room created — pending approval');
    }

    // ================= EDIT =================
    public function edit(Room $room)
    {
        $this->authorizeOwner($room);
        $room->load('images');
        return view('owner.edit', compact('room'));
    }

    // ================= UPDATE =================
    public function update(Request $request, Room $room)
    {
        $this->authorizeOwner($room);

        $data = $request->validate([
            'title' => 'sometimes|string|max:200',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'size' => 'nullable|string|max:50',
            'water_price' => 'nullable|numeric|min:0',
            'electric_price' => 'nullable|string|max:100',
            'address' => 'sometimes|string',
            'area' => 'nullable|string|max:100',
            'latitude' => 'sometimes|numeric',
            'longitude' => 'sometimes|numeric',
            'wifi' => 'nullable|boolean',
            'parking' => 'nullable|boolean',
            'room_type' => 'nullable|in:single,shared',
            'status' => 'sometimes|in:available,rented',
        ]);

        if ($request->has('wifi'))
            $data['wifi'] = $request->boolean('wifi');
        if ($request->has('parking'))
            $data['parking'] = $request->boolean('parking');

        $room->update($data);

        // ✅ Database notification
        Notification::notifyAdmins(
            'room_updated',
            '✏️ Room updated',
            "{$request->user()->name} updated \"{$room->title}\". Please review the changes.",
            $room->id
        );

        // ✅ Telegram notification
        $this->sendTelegram(
            "✏️ <b>Room Updated</b>\n" .
            "Title: {$room->title}\n" .
            "Owner: {$request->user()->name}\n" .
            "Please review the changes."
        );

        return redirect()->route('owner.dashboard')->with('success', 'Room updated');
    }

    // ================= DESTROY =================
    public function destroy(Room $room)
    {
        $this->authorizeOwner($room);

        foreach ($room->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $room->delete();
        return redirect()->route('owner.dashboard')->with('success', 'Room deleted');
    }

    // ================= UPLOAD IMAGE =================
    public function uploadImage(Request $request, Room $room)
    {
        $this->authorizeOwner($room);

        $request->validate([
            'image' => 'required',
            'image.*' => 'image|max:5120',
        ]);

        $files = $request->file('image');
        if (!is_array($files))
            $files = [$files];

        foreach ($files as $file) {
            $path = $file->store('rooms', 'public');
            $room->images()->create(['image_path' => $path]);
        }

        // ✅ Database notification
        Notification::notifyAdmins(
            'room_updated',
            '🖼️ Room images uploaded',
            "{$request->user()->name} uploaded new images for \"{$room->title}\".",
            $room->id
        );

        // ✅ Telegram notification
        $this->sendTelegram(
            "🖼️ <b>Room Images Uploaded</b>\n" .
            "Title: {$room->title}\n" .
            "Owner: {$request->user()->name}"
        );

        return back()->with('success', 'Images uploaded');
    }

    // ================= DELETE IMAGE =================
    public function deleteImage(Room $room, $imageId)
    {
        $this->authorizeOwner($room);
        $img = $room->images()->findOrFail($imageId);
        Storage::disk('public')->delete($img->image_path);
        $img->delete();
        return back()->with('success', 'Image deleted');
    }

    // ================= NOTIFICATIONS =================
    public function notifications()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->with('room')
            ->latest()
            ->take(20)
            ->get();

        $unreadCount = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread' => $unreadCount,
        ]);
    }

    public function markAsRead($id)
    {
        $notif = Notification::where('user_id', auth()->id())->findOrFail($id);
        $notif->update(['is_read' => true]);
        return response()->json(['ok' => true]);
    }

    public function markAllRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
        return response()->json(['ok' => true]);
    }

    // ================= AUTHORIZATION =================
    private function authorizeOwner(Room $room)
    {
        if (auth()->user()->role !== 'owner' || $room->user_id !== auth()->user()->id) {
            abort(403);
        }
    }

    // ================= TELEGRAM =================
    private function sendTelegram($message)
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (!$token || !$chatId) {
            \Log::warning('Telegram config missing');
            return;
        }

        $url = "https://api.telegram.org/bot{$token}/sendMessage";

        $data = [
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'HTML',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

        // ✅ បិទ SSL verification សម្រាប់ local development
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        $result = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        \Log::info('Telegram response: ' . $result);
        if ($error)
            \Log::error('Telegram curl error: ' . $error);
    }
}