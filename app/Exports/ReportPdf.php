<?php

namespace App\Exports;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ReportPdf
{
    // Generate PDF report
    public static function generate(Collection $borrowings, string $reportType, ?string $buildingName, ?string $statusText)
    {
        return Pdf::loadView(
            'admin.reports.pdf',
            [
                'borrowings'   => $borrowings,
                'reportType'   => $reportType,
                'buildingName' => $buildingName,
                'statusText'   => $statusText,
                'printedBy'    => Auth::user()->name,
                'printedAt'    => Carbon::now(),
            ]
        )
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'dpi' => 120,
                'defaultFont' => 'Times New Roman',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
    }
}
