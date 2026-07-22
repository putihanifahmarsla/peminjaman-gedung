<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Building;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Menampilkan halaman dashboard
    public function index()
    {
        $currentYear = Carbon::now()->year;

        // Statistik tahun berjalan
        $total = Borrowing::whereYear('start_date', $currentYear)->count();

        $pending = Borrowing::whereYear('start_date', $currentYear)
            ->where('status', 'pending')
            ->count();

        $approved = Borrowing::whereYear('start_date', $currentYear)
            ->where('status', 'approved')
            ->count();

        $rejected = Borrowing::whereYear('start_date', $currentYear)
            ->where('status', 'rejected')
            ->count();

        // Laporan per gedung bulan berjalan
        $currentMonth = Carbon::now()->month;

        $reports = DB::table('buildings')
            ->leftJoin('borrowings', function ($join) use ($currentMonth, $currentYear) {

                $join->on('buildings.id', '=', 'borrowings.building_id')
                    ->whereMonth('borrowings.start_date', $currentMonth)
                    ->whereYear('borrowings.start_date', $currentYear);
            })
            ->select(
                'buildings.building_name',
                DB::raw('COUNT(borrowings.id) as total'),
                DB::raw('SUM(CASE WHEN borrowings.status = "approved" THEN 1 ELSE 0 END) as approved'),
                DB::raw('SUM(CASE WHEN borrowings.status = "rejected" THEN 1 ELSE 0 END) as rejected')
            )
            ->groupBy('buildings.id', 'buildings.building_name')
            ->get();

        // Statistik penggunaan gedung (tahun berjalan)
        $chartData = Building::withCount([
            'borrowings as total' => function ($query) use ($currentYear) {
                $query->where('status', 'approved')
                    ->whereYear('start_date', $currentYear);
            }
        ])
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $totalBuildings = Building::count();

        $usedBuildings = Building::withCount([
            'borrowings as total' => function ($query) use ($currentYear) {
                $query->where('status', 'approved')
                    ->whereYear('start_date', $currentYear);
            }
        ])
            ->get()
            ->where('total', '>', 0)
            ->count();

        $unusedBuildings = $totalBuildings - $usedBuildings;

        return view(
            'admin.dashboard.index',
            compact(
                'total',
                'pending',
                'approved',
                'rejected',
                'reports',
                'chartData',
                'currentYear',
                'totalBuildings',
                'usedBuildings',
                'unusedBuildings'
            )
        );
    }
}
