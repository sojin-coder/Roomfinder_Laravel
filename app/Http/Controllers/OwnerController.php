<?php
namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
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

    public function create()
    {
        return view('owner.create');
    }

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

        // Checkbox values
        $data['wifi'] = $request->boolean('wifi');
        $data['parking'] = $request->boolean('parking');
        $data['room_type'] = $request->input('room_type', 'single');

        $request->user()->rooms()->create($data + [
            'approval_status' => 'pending',
            'status' => 'available',
        ]);

        return redirect()->route('owner.dashboard')->with('success', 'Room created — pending approval');
    }

    public function edit(Room $room)
    {
        $this->authorizeOwner($room);
        $room->load('images');
        return view('owner.edit', compact('room'));
    }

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
        return redirect()->route('owner.dashboard')->with('success', 'Room updated');
    }

    public function destroy(Room $room)
    {
        $this->authorizeOwner($room);
        foreach ($room->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $room->delete();
        return redirect()->route('owner.dashboard')->with('success', 'Room deleted');
    }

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

        return back()->with('success', 'Images uploaded');
    }

    public function deleteImage(Room $room, $imageId)
    {
        $this->authorizeOwner($room);
        $img = $room->images()->findOrFail($imageId);
        Storage::disk('public')->delete($img->image_path);
        $img->delete();
        return back()->with('success', 'Image deleted');
    }

    private function authorizeOwner(Room $room)
    {
        if (auth()->user()->role !== 'owner' || $room->user_id !== auth()->user()->id) {
            abort(403);
        }
    }
}