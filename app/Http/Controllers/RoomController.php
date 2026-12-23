<?php
namespace App\Http\Controllers;

use App\Models\Room;

class RoomController extends Controller
{
    public function show(Room $room)
    {
        // បើមិនមែន approved ត្រូវមានសិទ្ធិជា admin ឬ owner របស់បន្ទប់
        if ($room->approval_status !== 'approved') {
            $user = auth()->user();
            if (!$user || ($user->role !== 'admin' && $room->user_id !== $user->id)) {
                abort(404);
            }
        }

        $room->load(['images', 'category', 'owner']);

        // បើអ្នកប្រើបានជ្រើសសាលា (តាម query) គណនាចម្ងាយ
        $distance = null;
        if (request()->filled('school_id')) {
            $school = \App\Models\School::find(request('school_id'));
            if ($school) {
                $distance = $this->haversine(
                    $school->latitude,
                    $school->longitude,
                    $room->latitude,
                    $room->longitude
                );
            }
        }

        return view('rooms.show', compact('room', 'distance'));
    }

    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}