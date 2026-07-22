<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\BuildingImage;
use App\Models\BuildingSchedule;
use App\Models\CampusBuilding;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuildingController extends Controller
{
    // Menampilkan daftar gedung
    public function index(Request $request)
    {
        $query = Building::with([
            'campusBuilding',
            'facilities',
            'images'
        ])->orderBy('building_name', 'asc');

        if ($request->has('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('building_name', 'like', "%{$search}%")
                    ->orWhereHas('campusBuilding', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $buildings = $query->paginate(5)->appends($request->query());
        $campusBuildings = CampusBuilding::orderBy('name')->get();
        $facilities = Facility::all();

        return view('admin.buildings.index', compact('buildings', 'campusBuildings', 'facilities'));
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
            'campus_building_id' => 'nullable|exists:campus_buildings,id',
            'building_name' => 'required|string|max:255',
            'latitude' => 'nullable|string|numeric',
            'longitude' => 'nullable|string|numeric',
            'capacity' => 'required|integer',
            'room_type' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string',
            'images' => 'required|array|min:1|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,heic|max:2048',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id'
        ], [
            'images.required' => 'Minimal satu gambar harus diupload.',
            'images.min'      => 'Minimal satu gambar harus diupload.',
            'images.max'      => 'Maksimal 5 gambar.',
            'images.*.image'  => 'File harus berupa gambar.',
            'images.*.mimes'  => 'Format gambar harus JPG, JPEG, PNG, WEBP, atau HEIC.',
            'images.*.max'    => 'Ukuran setiap gambar maksimal 2 MB.',
        ]);

        $building = Building::create($validated);

        if ($request->has('facilities')) {

            $building->facilities()->sync($request->facilities);
        }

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

        return response()->json(['success' => true, 'message' => 'Gedung berhasil ditambahkan']);
    }

    // Mengubah gedung
    public function update(Request $request, Building $building)
    {
        $validated = $request->validate([
            'campus_building_id' => 'nullable|exists:campus_buildings,id',
            'building_name' => 'required|string|max:255',
            'latitude' => 'nullable|string|numeric',
            'longitude' => 'nullable|string|numeric',
            'capacity' => 'required|integer',
            'room_type' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,heic|max:2048',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id'
        ]);

        // Hapus gambar yang dipilih
        if ($request->filled('delete_images')) {

            foreach ($request->delete_images as $id) {

                $image = $building->images()
                    ->where('id', $id)
                    ->first();
                if ($image) {

                    Storage::disk('public')->delete($image->image);

                    $image->delete();
                }
            }
        }

        // Hitung gambar yang tersisa
        $currentImages = BuildingImage::where(
            'building_id',
            $building->id
        )->count();

        // Hitung gambar baru
        $newImages = count($request->file('images', []));

        // Maksimal 5
        if (($currentImages + $newImages) > 5) {

            return response()->json([
                'success' => false,
                'message' => 'Total gambar maksimal 5.'
            ], 422);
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
        foreach ($building->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $building->images()->delete();

        $building->delete();

        return response()->json(['success' => true, 'message' => 'Gedung berhasil dihapus']);
    }
}
