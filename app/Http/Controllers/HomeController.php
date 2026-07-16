<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Carbon\Carbon;

class HomeController extends Controller
{
    // Menampilkan halaman utama pengguna
    public function index()
    {
        return view('user.home.index');
    }

    // Menampilkan daftar gedung yang tersedia
    public function buildings()
    {
        // Mengambil gedung berserta fasilitas dan jadwal yang masih aktif
        $buildings = Building::with(['facilities', 'images', 'schedules' => function ($query) {
            $query->whereDate('schedule_date', '>=', Carbon::today())
                ->orderBy('schedule_date', 'asc')
                ->take(5);
        }])

            ->where('status', 'active')
            ->orderBy('building_name', 'asc')
            ->get();

        return view('user.home.buildings', compact('buildings'));
    }
}
