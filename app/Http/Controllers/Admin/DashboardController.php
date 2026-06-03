<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Borrowing::count();
        $pending = Borrowing::where('status', 'pending')->count();
        $approved = Borrowing::where('status', 'approved')->count();
        $rejected = Borrowing::where('status', 'rejected')->count();

        // Get reports for current month to show on dashboard
        $currentMonth = \Carbon\Carbon::now()->month;
        $currentYear = \Carbon\Carbon::now()->year;

        $reports = \Illuminate\Support\Facades\DB::table('buildings')
            ->leftJoin('borrowings', function ($join) use ($currentMonth, $currentYear) {
                $join->on('buildings.id', '=', 'borrowings.building_id')
                    ->whereMonth('borrowings.created_at', $currentMonth)
                    ->whereYear('borrowings.created_at', $currentYear);
            })
            ->select(
                'buildings.building_name',
                \Illuminate\Support\Facades\DB::raw('COUNT(borrowings.id) as total'),
                \Illuminate\Support\Facades\DB::raw('SUM(CASE WHEN borrowings.status = "approved" THEN 1 ELSE 0 END) as approved'),
                \Illuminate\Support\Facades\DB::raw('SUM(CASE WHEN borrowings.status = "rejected" THEN 1 ELSE 0 END) as rejected')
            )
            ->groupBy('buildings.id', 'buildings.building_name')
            ->get();

        // Get monthly borrowing data for the current year for Chart.js
        $monthlyBorrowings = Borrowing::selectRaw('MONTH(start_date) as month, COUNT(*) as total')
            ->whereYear('start_date', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->all();

        $chartData = [];
        for ($m = 1; $m <= 12; $m++) {
            $chartData[] = $monthlyBorrowings[$m] ?? 0;
        }

        return view('admin.dashboard.index', compact('total', 'pending', 'approved', 'rejected', 'reports', 'chartData'));
    }
}
