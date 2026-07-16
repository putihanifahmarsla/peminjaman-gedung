<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\BuildingImage;
use App\Models\BuildingSchedule;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuildingController extends Controller
{
    // Menampilkan daftar gedung
    public function index(Request $request)
    {
        $query = Building::with([
            'facilities',
            'images'
        ])->orderBy('building_name', 'asc');

        if ($request->has('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('building_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $buildings = $query->paginate(5)->appends($request->query());
        $facilities = Facility::all();

        return view('admin.buildings.index', compact('buildings', 'facilities'));
    }

    // Menampilkan detail gedung
    public function show(Building $building)
    {
        $building->load('facilities', 'images');

        $schedules = BuildingSchedule::with('borrowing')
            ->where('building_id', $building->id)
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        return view('admin.buildings.show', compact('building', 'schedules'));
    }

    // Menambahkan gedung
    public function store(Request $request)
    {
        $validated = $request->validate([
            'building_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|string|numeric',
            'longitude' => 'nullable|string|numeric',
            'capacity' => 'required|integer',
            'room_type' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,heic|max:2048',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id'
        ]);

        $building = Building::create($validated);

        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $file) {

                $path = $file->store(
                    'buildings',
                    'public'
                );

                $building->images()->create([
                    'image' => $path
                ]);
            }
        }

        if ($request->has('facilities')) {
            $building->facilities()->sync($request->facilities);
        }

        return response()->json(['success' => true, 'message' => 'Gedung berhasil ditambahkan']);
    }

    // Mengubah gedung
    public function update(Request $request, Building $building)
    {
        $validated = $request->validate([
            'building_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|string|numeric',
            'longitude' => 'nullable|string|numeric',
            'capacity' => 'required|integer',
            'room_type' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,heic|max:2048',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id'
        ]);

        if ($request->filled('delete_images')) {

            foreach ($request->delete_images as $id) {

                $image = BuildingImage::find($id);

                if ($image) {

                    Storage::disk('public')->delete($image->image);

                    $image->delete();
                }
            }
        }

        $building->update($validated);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('buildings', 'public');
                $building->images()->create(['image' => $path]);
            }
        }

        if ($request->has('facilities')) {
            $building->facilities()->sync($request->facilities);
        } else {
            $building->facilities()->detach();
        }

        return response()->json(['success' => true, 'message' => 'Gedung berhasil diupdate']);
    }

    // Menghapus gedung
    public function destroy(Building $building)
    {
        if ($building->image) {
            Storage::disk('public')->delete($building->image);
        }
        $building->delete();

        return response()->json(['success' => true, 'message' => 'Gedung berhasil dihapus']);
    }
}
