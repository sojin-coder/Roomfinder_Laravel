<?php
namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Room;

class FavoriteController extends Controller
{
    public function index()
    {
        $rooms = Room::whereHas('favorites', fn($q) => $q->where('user_id', auth()->id()))
            ->with('images')->get();
        return view('favorites', compact('rooms'));
    }

    public function toggle(Room $room)
    {
        $existing = Favorite::where('user_id', auth()->id())
            ->where('room_id', $room->id)->first();
        if ($existing)
            $existing->delete();
        else
            Favorite::create(['user_id' => auth()->id(), 'room_id' => $room->id]);
        return back();
    }
}