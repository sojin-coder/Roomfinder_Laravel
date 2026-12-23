<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Room;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pending = Room::with(['images', 'owner'])->where('approval_status', 'pending')->latest()->get();
        return view('admin.dashboard', compact('pending'));
    }

    public function approve(Room $room)
    {
        $room->update(['approval_status' => 'approved']);
        return back()->with('success', 'Room approved');
    }

    public function reject(Room $room)
    {
        $room->update(['approval_status' => 'rejected']);
        return back()->with('success', 'Room rejected');
    }
    public function settings()
    {
        $setting = \App\Models\Setting::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'RoomFinder',
                'slogan' => 'Find a Room. Start Your Journey.',
            ]
        );

        return view('admin.settings', compact('setting'));
    }

    public function updateSettings(Request $request)
    {
        $setting = \App\Models\Setting::firstOrCreate(['id' => 1]);

        $data = $request->validate([
            'site_name' => 'required|string|max:100',
            'slogan' => 'nullable|string|max:200',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // លុប Logo ចាស់
            if ($setting->logo && \Storage::disk('public')->exists($setting->logo)) {
                \Storage::disk('public')->delete($setting->logo);
            }
            $path = $request->file('logo')->store('settings', 'public');
            $data['logo'] = $path;
        }

        $setting->update($data);

        return redirect()->route('admin.settings')
            ->with('success', 'Settings updated successfully');
    }
}
