<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\BuildingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuildingController extends Controller
{
    public function index(Request $request)
    {
        $query = Building::with('facilities');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('building_name', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
        }

        $buildings = $query->paginate(10)->appends($request->query());
        $facilities = \App\Models\Facility::all();

        return view('admin.buildings.index', compact('buildings', 'facilities'));
    }

    public function show(Building $building)
    {
        $building->load('facilities');

        $schedules = BuildingSchedule::with('borrowing')
            ->where('building_id', $building->id)
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        return view('admin.buildings.show', compact('building', 'schedules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'building_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer',
            'room_type' => 'required|string|max:100',
            'status' => 'required|in:active,maintenance',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('buildings', 'public');
        }

        $building = Building::create($validated);

        if ($request->has('facilities')) {
            $building->facilities()->sync($request->facilities);
        }

        return response()->json(['success' => true, 'message' => 'Gedung berhasil ditambahkan']);
    }

    public function update(Request $request, Building $building)
    {
        $validated = $request->validate([
            'building_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer',
            'room_type' => 'required|string|max:100',
            'status' => 'required|in:active,maintenance',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id'
        ]);

        if ($request->hasFile('image')) {
            if ($building->image) {
                Storage::disk('public')->delete($building->image);
            }
            $validated['image'] = $request->file('image')->store('buildings', 'public');
        }

        $building->update($validated);

        if ($request->has('facilities')) {
            $building->facilities()->sync($request->facilities);
        } else {
            $building->facilities()->detach();
        }

        return response()->json(['success' => true, 'message' => 'Gedung berhasil diupdate']);
    }

    public function destroy(Building $building)
    {
        if ($building->image) {
            Storage::disk('public')->delete($building->image);
        }
        $building->delete();
        return response()->json(['success' => true, 'message' => 'Gedung berhasil dihapus']);
    }
}
