<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Building;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        return view('user.home.index');
    }

    public function buildings()
    {
        // Mengambil gedung berserta fasilitas dan jadwal yang masih aktif
        $buildings = Building::with(['facilities', 'schedules' => function ($query) {
            $query->whereDate('schedule_date', '>=', Carbon::today())
                ->orderBy('schedule_date', 'asc')
                ->take(5);
        }])->get();

        return view('user.home.buildings', compact('buildings'));
    }
}
