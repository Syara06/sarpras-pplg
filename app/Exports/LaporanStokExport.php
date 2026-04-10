<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanStokExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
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
                'tanggal' => $item->tanggal_transaksi->format('d/m/Y'),
                'alat' => $item->tool?->nama_alat ?? $item->nama_alat_manual,
                'kategori' => $item->tool?->kategori?->nama_kategori ?? '-',
                'tipe_transaksi' => $this->getTipeTransaksi($item->tipe_transaksi),
                'kondisi' => $this->getKondisi($item->kondisi),
                'qty' => $item->qty,
                'petugas' => $item->petugas?->name ?? 'Sistem',
                'keterangan' => $item->keterangan ?? '-',
            ];
        });
    }

    private function getTipeTransaksi($type)
    {
        return match($type) {
            'masuk' => 'Barang Masuk',
            'keluar' => 'Barang Keluar',
            'rusak' => 'Maintenance/Rusak',
            default => $type,
        };
    }

    private function getKondisi($kondisi)
    {
        return match($kondisi) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            'hilang' => 'Hilang',
            'maintenance' => 'Maintenance',
            default => $kondisi,
        };
    }

    public function headings(): array
    {
        return [
            'No',
            'ID Alat',
            'Tanggal',
            'Nama Alat',
            'Kategori',
            'Tipe Transaksi',
            'Kondisi',
            'Qty',
            'Petugas',
            'Keterangan',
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
            'C' => 12,
            'D' => 20,
            'E' => 15,
            'F' => 18,
            'G' => 15,
            'H' => 8,
            'I' => 15,
            'J' => 25,
        ];
    }
}
