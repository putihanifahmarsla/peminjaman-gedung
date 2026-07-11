<?php

namespace App\Exports;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportPdf
{
    public static function generate($borrowings, $reportType, $buildingName, $statusText)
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
