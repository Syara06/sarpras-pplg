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
        .status {
            display: inline-block;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
        }
        .status-waiting {
            background-color: #FCD34D;
            color: #78350F;
        }
        .status-approved {
            background-color: #DBEAFE;
            color: #1E40AF;
        }
        .status-rejected {
            background-color: #FEE2E2;
            color: #991B1B;
        }
        .status-returned {
            background-color: #DCFCE7;
            color: #15803D;
        }
        .summary {
            margin-top: 15px;
            font-size: 10px;
            color: #666;
            text-align: center;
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
        <h1>Laporan Peminjaman Alat</h1>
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
    @if($peminjaman->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 8%;">ID</th>
                    <th style="width: 18%;">Peminjam</th>
                    <th style="width: 18%;">Alat</th>
                    <th style="width: 5%;">Qty</th>
                    <th style="width: 10%;">Tgl Pinjam</th>
                    <th style="width: 10%;">Tgl Rencana</th>
                    <th style="width: 12%;">Status</th>
                    <th style="width: 14%;">Tujuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $key => $item)
                    <tr>
                        <td style="text-align: center;">{{ $key + 1 }}</td>
                        <td>#{{ $item->id_peminjaman }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->alat->nama_alat }}</td>
                        <td style="text-align: center;">{{ $item->qty }}</td>
                        <td>{{ $item->tgl_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $item->tgl_kembali_direncanakan->format('d/m/Y') }}</td>
                        <td>
                            <span class="status
                                @switch($item->status_peminjaman)
                                    @case('belum_disetujui') status-waiting @break
                                    @case('disetujui') status-approved @break
                                    @case('rejected') status-rejected @break
                                    @case('returned') status-returned @break
                                @endswitch">
                                {{ match($item->status_peminjaman) {
                                    'belum_disetujui' => 'Menunggu',
                                    'disetujui' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                    'returned' => 'Dikembalikan',
                                    default => $item->status_peminjaman
                                } }}
                            </span>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($item->purpose, 20) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <strong>Total Data: {{ $peminjaman->count() }} peminjaman</strong>
            | Disetujui: {{ $peminjaman->where('status_peminjaman', 'disetujui')->count() }}
            | Menunggu: {{ $peminjaman->where('status_peminjaman', 'belum_disetujui')->count() }}
            | Dikembalikan: {{ $peminjaman->where('status_peminjaman', 'returned')->count() }}
        </div>
    @else
        <div style="text-align: center; padding: 30px; color: #999;">
            <p style="font-size: 12px;">Tidak ada data peminjaman untuk periode ini</p>
        </div>
    @endif

    <!-- FOOTER -->
    <div class="footer">
        <p>Laporan ini dihasilkan otomatis oleh sistem pada {{ now()->format('l, d MMMM Y H:i:s') }}</p>
    </div>
</body>
</html>
