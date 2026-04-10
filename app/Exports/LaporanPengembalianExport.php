<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPengembalianExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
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
                'id_alat' => $item->peminjaman->id_alat ?? '-',
                'peminjam' => $item->peminjaman->user->name,
                'email' => $item->peminjaman->user->email,
                'alat' => $item->peminjaman->alat->nama_alat,
                'tgl_kembali' => $item->tgl_kembali_aktual->format('d/m/Y'),
                'petugas' => $item->user->name ?? 'Sistem',
                'kondisi' => $this->getKondisi($item->kondisi_alat),
                'denda' => 'Rp ' . number_format($item->denda, 0, ',', '.'),
                'status' => $this->getStatus($item->status_pengembalian),
            ];
        });
    }

    private function getKondisi($kondisi)
    {
        return match($kondisi) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            'hilang' => 'Hilang',
            default => $kondisi,
        };
    }

    private function getStatus($status)
    {
        return match($status) {
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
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
            'Tgl Kembali',
            'Petugas',
            'Kondisi',
            'Denda',
            'Status',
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
            'G' => 15,
            'H' => 15,
            'I' => 18,
            'J' => 13,
        ];
    }
}
