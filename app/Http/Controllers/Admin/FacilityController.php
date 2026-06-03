<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        $query = Facility::query();
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        $facilities = $query->paginate(10)->appends($request->query());
        return view('admin.facilities.index', compact('facilities'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Facility::create($request->only('name'));
        return response()->json(['success' => true, 'message' => 'Fasilitas berhasil ditambahkan']);
    }

    public function update(Request $request, Facility $facility)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $facility->update($request->only('name'));
        return response()->json(['success' => true, 'message' => 'Fasilitas berhasil diupdate']);
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        return response()->json(['success' => true, 'message' => 'Fasilitas berhasil dihapus']);
    }
}
