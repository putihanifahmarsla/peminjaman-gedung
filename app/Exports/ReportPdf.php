<?php

namespace App\Exports;

use Barryvdh\DomPDF\Facade\Pdf;

class ReportPdf
{
    public static function generate($borrowings, $reportType, $buildingName, $statusText)
    {
        return Pdf::loadView('admin.reports.pdf', [
            'borrowings'   => $borrowings,
            'reportType'   => $reportType,
            'buildingName' => $buildingName,
            'statusText'   => $statusText,
        ])->setPaper('a4', 'portrait');
    }
}
