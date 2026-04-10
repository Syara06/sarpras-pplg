<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPeminjamanExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data->map(function ($item, $key) {
            return [
                'no' => $key + 1,
                'id_alat' => $item->id_alat ?? '-',
                'peminjam' => $item->user->name,
                'email' => $item->user->email,
                'alat' => $item->alat->nama_alat,
                'jumlah' => $item->qty . ' unit',
                'tgl_pinjam' => $item->tgl_pinjam->format('d/m/Y'),
                'tgl_rencana_kembali' => $item->tgl_kembali_direncanakan->format('d/m/Y'),
                'status' => $this->getStatus($item->status_peminjaman),
                'tujuan' => $item->purpose ?? '-',
            ];
        });
    }

    private function getStatus($status)
    {
        return match($status) {
            'belum_disetujui' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'rejected' => 'Ditolak',
            'returned' => 'Dikembalikan',
            default => $status,
        };
    }

    public function headings(): array
    {
        return [
            'No',
            'ID Alat',
            'Nama Peminjam',
            'Email',
            'Alat',
            'Jumlah',
            'Tgl Pinjam',
            'Tgl Rencana Kembali',
            'Status',
            'Tujuan',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E40AF']],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 10,
            'C' => 15,
            'D' => 20,
            'E' => 20,
            'F' => 12,
            'G' => 12,
            'H' => 18,
            'I' => 13,
            'J' => 25,
        ];
    }
}
