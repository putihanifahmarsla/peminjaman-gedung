<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExcel implements FromCollection, WithHeadings
{
    // Data yang akan diexport ke Excel
    protected Collection $reports;

    // Menerima data laporan dari controller
    public function __construct(Collection $reports)
    {
        $this->reports = $reports;
    }

    // Mengubah data menjadi array
    public function collection()
    {
        return $this->reports->map(function ($item) {

            return [
                'Kode Peminjaman'   => $item->borrowing_code,
                'Nama Peminjam'     => $item->borrowing_name,
                'Gedung'            => $item->building->building_name ?? '-',
                'Jenis Peminjam'    => $item->borrowing_type,
                'Jumlah Peserta'    => $item->participant_count,
                'Tanggal Mulai'     => $item->start_date,
                'Tanggal Selesai'   => $item->end_date,
                'Waktu Mulai'       => $item->start_time,
                'Waktu Selesai'     => $item->end_time,
                'Status'            => ucfirst($item->status),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Kode Peminjaman',
            'Nama Peminjam',
            'Gedung',
            'Jenis Peminjam',
            'Jumlah Peserta',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Waktu Mulai',
            'Waktu Selesai',
            'Status'
        ];
    }
}
