<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ReportExcel;
use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Building;
use App\Exports\ReportPdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Menampilkan daftar laporan
    public function index(Request $request)
    {
        $buildings = Building::orderBy('building_name')->get();

        $reports = collect();

        $pendingCount = 0;
        $approvedCount = 0;
        $rejectedCount = 0;

        if ($request->filled('report_type')) {

            $query = $this->filterReports($request);

            $pendingCount = (clone $query)
                ->where('status', 'pending')
                ->count();

            $approvedCount = (clone $query)
                ->where('status', 'approved')
                ->count();

            $rejectedCount = (clone $query)
                ->where('status', 'rejected')
                ->count();

            $reports = $query
                ->latest()
                ->paginate(5)
                ->withQueryString();
        }

        return view(
            'admin.reports.index',
            compact(
                'buildings',
                'reports',
                'pendingCount',
                'approvedCount',
                'rejectedCount'
            )
        );
    }

    // Filter laporan
    private function filterReports(Request $request)
    {
        $query = Borrowing::with('building');

        // Filter Tipe Laporan
        switch ($request->report_type) {

            case 'daily':

                if ($request->filled('date')) {

                    $query->whereDate(
                        'start_date',
                        $request->date
                    );
                }

                break;

            case 'monthly':

                if ($request->filled('month')) {

                    $date = Carbon::parse(
                        $request->month
                    );

                    $query->whereMonth(
                        'start_date',
                        $date->month
                    );

                    $query->whereYear(
                        'start_date',
                        $date->year
                    );
                }

                break;

            case 'yearly':

                if ($request->filled('year')) {

                    $query->whereYear(
                        'start_date',
                        $request->year
                    );
                }

                break;

            case 'custom':

                if (
                    $request->filled('start_date') &&
                    $request->filled('end_date')
                ) {

                    $query->whereBetween(
                        'start_date',
                        [
                            $request->start_date,
                            $request->end_date
                        ]
                    );
                }

                break;
        }

        // Filter Gedung
        if ($request->filled('building_id')) {

            $query->where(
                'building_id',
                $request->building_id
            );
        }

        // Filter Status
        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }

        return $query;
    }

    // Export PDF
    public function print(Request $request)
    {
        $borrowings = $this->filterReports($request)
            ->latest()
            ->get();

        $reportType = match ($request->report_type) {
            'daily'   => 'Harian',
            'monthly' => 'Bulanan',
            'yearly'  => 'Tahunan',
            'custom'  => 'Custom',
            default   => null,
        };

        $buildingName = null;

        if ($request->filled('building_id')) {

            $building = Building::find(
                $request->building_id
            );

            $buildingName = $building?->building_name;
        }

        $statusText = match ($request->status) {
            'pending'  => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => null,
        };

        return ReportPdf::generate(
            $borrowings,
            $reportType,
            $buildingName,
            $statusText
        )->download('laporan-peminjaman-gedung.pdf');
    }

    // Export Excel
    public function exportExcel(Request $request)
    {
        $reports = $this->filterReports($request)
            ->latest()
            ->get();

        return Excel::download(
            new ReportExcel($reports),
            'laporan-peminjaman-gedung.xlsx'
        );
    }
}
