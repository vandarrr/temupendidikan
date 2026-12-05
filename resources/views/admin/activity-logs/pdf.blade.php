
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Aktivitas</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #334155;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            font-size: 19px;
            color: #1e293b;
            margin: 0 0 5px;
        }

        .header p {
            color: #64748b;
            margin: 0;
            font-size: 10px;
        }

        .info {
            margin-bottom: 15px;
            width: 100%;
        }

        .info td {
            padding: 4px 0;
            vertical-align: top;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background-color: #eef2ff;
            color: #3730a3;
            font-weight: bold;
            text-align: left;
            padding: 9px 7px;
            border: 1px solid #cbd5e1;
        }

        table.data td {
            padding: 8px 7px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }

        table.data tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 9px;
            color: #64748b;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>LAPORAN RIWAYAT AKTIVITAS</h1>
        <p>TemuPendidikan</p>
        <p>Dokumentasi aktivitas pengguna sistem</p>
    </div>

    <table class="info">
        <tr>
            <td width="15%">Kata Pencarian</td>
            <td width="35%">: {{ $filters['search'] ?: 'Semua' }}</td>

            <td width="15%">Jenis Aktivitas</td>
            <td>: {{ $filters['action'] ?: 'Semua' }}</td>
        </tr>

        <tr>
            <td>Tanggal Awal</td>
            <td>: {{ $filters['date_from'] ?: 'Tidak ditentukan' }}</td>

            <td>Tanggal Akhir</td>
            <td>: {{ $filters['date_to'] ?: 'Tidak ditentukan' }}</td>
        </tr>

        <tr>
            <td>Total Data</td>
            <td colspan="3">: {{ $logs->count() }} aktivitas</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="4%" class="center">No</th>
                <th width="15%">Nama Pengguna</th>
                <th width="17%">Email</th>
                <th width="13%">Aktivitas</th>
                <th width="27%">Deskripsi</th>
                <th width="11%">IP Address</th>
                <th width="13%">Waktu</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($logs as $index => $log)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $log->actor_name }}</td>
                    <td>{{ $log->actor_email ?? '-' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                    <td>{{ $log->description }}</td>
                    <td>{{ $log->ip_address ?? '-' }}</td>
                    <td>
                        {{ $log->created_at->format('d/m/Y H:i:s') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Tidak ada data aktivitas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
