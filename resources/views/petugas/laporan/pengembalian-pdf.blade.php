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
            font-size: 10px;
        }
        table th {
            background-color: #1E40AF;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #1E40AF;
            font-size: 9px;
        }
        table td {
            padding: 6px 8px;
            border: 1px solid #ddd;
            font-size: 9px;
        }
        table tr:nth-child(even) {
            background-color: #f5f5f5;
        }
        table tr:hover {
            background-color: #efefef;
        }
        .badge {
            display: inline-block;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
        }
        .status-pending {
            background-color: #FCD34D;
            color: #78350F;
        }
        .status-approved {
            background-color: #DCFCE7;
            color: #15803D;
        }
        .status-rejected {
            background-color: #FEE2E2;
            color: #991B1B;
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
        .summary-box {
            margin-top: 15px;
            padding: 12px;
            background-color: #DBEAFE;
            border-left: 4px solid #1E40AF;
            border-radius: 3px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #1E40AF;
            margin-top: 5px;
        }
        .summary-stats {
            font-size: 9px;
            color: #555;
            margin-top: 6px;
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
        <h1>Laporan Pengembalian Alat</h1>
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
    @if($pengembalian->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 8%;">ID</th>
                    <th style="width: 16%;">Peminjam</th>
                    <th style="width: 16%;">Alat</th>
                    <th style="width: 10%;">Tgl Kembali</th>
                    <th style="width: 12%;">Kondisi</th>
                    <th style="width: 12%;">Denda</th>
                    <th style="width: 11%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengembalian as $key => $item)
                    <tr>
                        <td style="text-align: center;">{{ $key + 1 }}</td>
                        <td>#{{ $item->id_pengembalian }}</td>
                        <td>{{ $item->peminjaman->user->name }}</td>
                        <td>{{ $item->peminjaman->alat->nama_alat }}</td>
                        <td>{{ $item->tgl_kembali_aktual->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge 
                                @switch($item->kondisi_alat)
                                    @case('baik') kondisi-baik @break
                                    @case('rusak_ringan') kondisi-ringan @break
                                    @case('rusak_berat') kondisi-berat @break
                                    @case('hilang') kondisi-hilang @break
                                @endswitch">
                                {{ match($item->kondisi_alat) {
                                    'baik' => 'Baik',
                                    'rusak_ringan' => 'Ringan',
                                    'rusak_berat' => 'Berat',
                                    'hilang' => 'Hilang',
                                    default => $item->kondisi_alat
                                } }}
                            </span>
                        </td>
                        <td style="text-align: right;">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge
                                @switch($item->status_pengembalian)
                                    @case('pending') status-pending @break
                                    @case('approved') status-approved @break
                                    @case('rejected') status-rejected @break
                                @endswitch">
                                {{ match($item->status_pengembalian) {
                                    'pending' => 'Menunggu',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                    default => $item->status_pengembalian
                                } }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- SUMMARY DENDA -->
        <div class="summary-box">
            <div style="font-size: 10px; font-weight: bold; color: #1E40AF;">TOTAL DENDA YANG HARUS DIBAYAR</div>
            <div class="summary-value">Rp {{ number_format($pengembalian->sum('denda'), 0, ',', '.') }}</div>
            <div class="summary-stats">
                Total: {{ $pengembalian->count() }} pengembalian |
                Disetujui: {{ $pengembalian->where('status_pengembalian', 'approved')->count() }} |
                Menunggu: {{ $pengembalian->where('status_pengembalian', 'pending')->count() }}
            </div>
        </div>
    @else
        <div style="text-align: center; padding: 30px; color: #999;">
            <p style="font-size: 12px;">Tidak ada data pengembalian untuk periode ini</p>
        </div>
    @endif

    <!-- FOOTER -->
    <div class="footer">
        <p>Laporan ini dihasilkan otomatis oleh sistem pada {{ now()->format('l, d MMMM Y H:i:s') }}</p>
    </div>
</body>
</html>
