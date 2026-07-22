<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampusBuilding;
use Illuminate\Http\Request;

class CampusBuildingController extends Controller
{
    // Menampilkan daftar gedung
    public function index(Request $request)
    {
        $query = CampusBuilding::query();
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        $campusBuildings = $query->paginate(5)->appends($request->query());

        return view('admin.campus-buildings.index', compact('campusBuildings'));
    }

    // Menambahkan gedung
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        CampusBuilding::create($request->only('name'));

        return response()->json(['success' => true, 'message' => 'Gedung berhasil ditambahkan']);
    }

    // Mengubah gedung
    public function update(Request $request, CampusBuilding $campusBuilding)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $campusBuilding->update($request->only('name'));

        return response()->json(['success' => true, 'message' => 'Gedung berhasil diupdate']);
    }

    // Menghapus gedung
    public function destroy(CampusBuilding $campusBuilding)
    {
        $campusBuilding->delete();

        return response()->json(['success' => true, 'message' => 'Gedung berhasil dihapus']);
    }
}
