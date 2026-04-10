<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Calibri', Arial, sans-serif;
            color: #2c3e50;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 4px solid #1E40AF;
            padding-bottom: 20px;
        }
        .school-name {
            font-size: 13px;
            font-weight: bold;
            color: #1E40AF;
            margin-bottom: 3px;
        }
        h1 {
            color: #1E40AF;
            font-size: 20px;
            margin: 8px 0;
            text-transform: uppercase;
            font-weight: bold;
        }
        .header-info {
            font-size: 10px;
            color: #555;
            margin-top: 8px;
        }
        .header-info p {
            margin: 3px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 9px;
        }
        table th {
            background-color: #1E40AF;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #1E40AF;
            font-size: 8px;
        }
        table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
            font-size: 8px;
        }
        table tr:nth-child(even) {
            background-color: #f5f5f5;
        }
        table tr:hover {
            background-color: #efefef;
        }
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-align: center;
        }
        .tipe-masuk {
            background-color: #DCFCE7;
            color: #15803D;
        }
        .tipe-keluar {
            background-color: #DBEAFE;
            color: #1E40AF;
        }
        .tipe-rusak {
            background-color: #FEF3C7;
            color: #92400E;
        }
        .kondisi-baik {
            background-color: #DCFCE7;
            color: #15803D;
        }
        .kondisi-ringan {
            background-color: #FEF3C7;
            color: #92400E;
        }
        .kondisi-berat {
            background-color: #FEE2E2;
            color: #991B1B;
        }
        .kondisi-hilang {
            background-color: #F3F4F6;
            color: #374151;
        }
        .summary {
            margin-top: 15px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }
        .summary-box {
            padding: 8px;
            background-color: #DBEAFE;
            border-left: 3px solid #1E40AF;
            border-radius: 2px;
            text-align: center;
        }
        .summary-label {
            font-size: 7px;
            font-weight: bold;
            color: #1E40AF;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .summary-value {
            font-size: 14px;
            font-weight: bold;
            color: #1E40AF;
        }
        .footer {
            margin-top: 25px;
            font-size: 9px;
            color: #888;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="school-name">SEKOLAH MENENGAH KEJURUAN</div>
        <h1>Laporan Stok Alat</h1>
        <div class="header-info">
            <p>Lab Sarpras | {{ now()->format('d MMMM Y H:i') }}</p>
            @if(isset($filters['dari_tanggal']) || isset($filters['sampai_tanggal']))
                <p>
                    Periode: 
                    <strong>
                        {{ isset($filters['dari_tanggal']) ? \Carbon\Carbon::parse($filters['dari_tanggal'])->format('d/m/Y') : '-- ' }} 
                        s/d 
                        {{ isset($filters['sampai_tanggal']) ? \Carbon\Carbon::parse($filters['sampai_tanggal'])->format('d/m/Y') : '-- ' }}
                    </strong>
                </p>
            @endif
        </div>
    </div>

    <!-- TABLE -->
    @if($stok->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 8%;">Tanggal</th>
                    <th style="width: 16%;">Alat</th>
                    <th style="width: 8%;">Kategori</th>
                    <th style="width: 9%;">Tipe</th>
                    <th style="width: 10%;">Kondisi</th>
                    <th style="width: 5%;">Qty</th>
                    <th style="width: 12%;">Petugas</th>
                    <th style="width: 18%;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stok as $key => $item)
                    <tr>
                        <td style="text-align: center;">{{ $key + 1 }}</td>
                        <td>{{ $item->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td><strong>{{ $item->tool->nama_alat }}</strong></td>
                        <td>{{ $item->tool->kategori->nama_kategori ?? '-' }}</td>
                        <td>
                            <span class="badge
                                @switch($item->tipe_transaksi)
                                    @case('masuk') tipe-masuk @break
                                    @case('keluar') tipe-keluar @break
                                    @case('rusak') tipe-rusak @break
                                @endswitch">
                                {{ match($item->tipe_transaksi) {
                                    'masuk' => 'Masuk',
                                    'keluar' => 'Keluar',
                                    'rusak' => 'Maintenance',
                                    default => $item->tipe_transaksi
                                } }}
                            </span>
                        </td>
                        <td>
                            <span class="badge
                                @switch($item->kondisi)
                                    @case('baik') kondisi-baik @break
                                    @case('rusak_ringan') kondisi-ringan @break
                                    @case('rusak_berat') kondisi-berat @break
                                    @case('hilang') kondisi-hilang @break
                                @endswitch">
                                {{ match($item->kondisi) {
                                    'baik' => 'Baik',
                                    'rusak_ringan' => 'Ringan',
                                    'rusak_berat' => 'Berat',
                                    'hilang' => 'Hilang',
                                    default => $item->kondisi
                                } }}
                            </span>
                        </td>
                        <td style="text-align: center; font-weight: bold;">{{ $item->qty }}</td>
                        <td>{{ $item->petugas->name ?? 'Sistem' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->keterangan ?? '-', 25) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- SUMMARY -->
        <div class="summary">
            <div class="summary-box">
                <div class="summary-label">Total</div>
                <div class="summary-value">{{ $stok->count() }}</div>
            </div>
            <div class="summary-box">
                <div class="summary-label">Masuk</div>
                <div class="summary-value">+{{ $stok->where('tipe_transaksi', 'masuk')->sum('qty') }}</div>
            </div>
            <div class="summary-box">
                <div class="summary-label">Keluar</div>
                <div class="summary-value">-{{ $stok->where('tipe_transaksi', 'keluar')->sum('qty') }}</div>
            </div>
            <div class="summary-box">
                <div class="summary-label">Maintenance</div>
                <div class="summary-value">{{ $stok->where('tipe_transaksi', 'rusak')->sum('qty') }}</div>
            </div>
            <div class="summary-box">
                <div class="summary-label">Netto</div>
                <div class="summary-value">{{ $stok->where('tipe_transaksi', 'masuk')->sum('qty') - $stok->where('tipe_transaksi', 'keluar')->sum('qty') }}</div>
            </div>
        </div>
    @else
        <div style="text-align: center; padding: 30px; color: #999;">
            <p style="font-size: 12px;">Tidak ada data stok untuk periode ini</p>
        </div>
    @endif

    <!-- FOOTER -->
    <div class="footer">
        <p>Laporan ini dihasilkan otomatis oleh sistem pada {{ now()->format('l, d MMMM Y H:i:s') }}</p>
    </div>
</body>
</html>
