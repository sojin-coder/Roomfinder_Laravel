<?php
namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\School;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function viewpage()
    {
        return view('welcome'); // ឬ view ណាមួយដែលអ្នកចង់បង្ហាញ
    }
    public function info()
    {
        return view('info');
    }

    public function index(Request $request)
    {
        $rooms = Room::with(['images', 'category', 'owner:id,name,phone,telegram'])
            ->where('approval_status', 'approved')
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(fn($w) => $w->where('title', 'like', '%' . $request->q . '%')
                    ->orWhere('address', 'like', '%' . $request->q . '%'));
            })
            ->when($request->filled('area'), fn($q) => $q->where('area', $request->area))
            ->when($request->filled('room_type'), fn($q) => $q->where('room_type', $request->room_type))
            ->when($request->filled('min_price'), fn($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->filled('max_price'), fn($q) => $q->where('price', '<=', $request->max_price))
            ->when($request->filled('wifi'), fn($q) => $q->where('wifi', true))
            ->when($request->filled('parking'), fn($q) => $q->where('parking', true))
            ->latest()
            ->get();

        $schools = School::all();
        $selectedSchool = $request->filled('school_id')
            ? School::find($request->school_id)
            : null;

        // បើជ្រើសសាលា គណនាចម្ងាយ
        if ($selectedSchool) {
            $rooms = $rooms->map(function ($room) use ($selectedSchool) {
                $room->distance = $this->haversine(
                    $selectedSchool->latitude,
                    $selectedSchool->longitude,
                    $room->latitude,
                    $room->longitude
                );
                return $room;
            });
        }

        $areas = Room::whereNotNull('area')->distinct()->pluck('area');

        return view('home', compact('rooms', 'schools', 'selectedSchool', 'areas'));
    }

    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}