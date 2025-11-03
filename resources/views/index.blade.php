<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fb;
            margin: 40px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background-color: #007bff;
            color: white;
        }

        th, td {
            padding: 14px 18px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #eaf3ff;
            transition: 0.3s;
        }

        .status {
            padding: 6px 12px;
            border-radius: 6px;
            color: white;
            font-weight: 600;
        }

        .status.Menunggu { background-color: #ffc107; }
        .status.Disetujui { background-color: #28a745; }
        .status.Ditolak { background-color: #dc3545; }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <h1>📊 Laporan Keuangan</h1>

    <table>
        <thead>
            <tr>
                <th>ID Laporan</th>
                <th>Periode</th>
                <th>Total Pemasukan (Rp)</th>
                <th>Total Pengeluaran (Rp)</th>
                <th>Laba / Rugi (Rp)</th>
                <th>Disetujui Oleh</th>
                <th>Dibuat Oleh</th>
                <th>Catatan</th>
                <th>Status</th>
                <th>Nomor Dokumen</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporan as $data)
            <tr>
                <td>{{ $data->id_laporan }}</td>
                <td>{{ $data->periode }}</td>
                <td>{{ number_format($data->total_pemasukan, 2, ',', '.') }}</td>
                <td>{{ number_format($data->total_pengeluaran, 2, ',', '.') }}</td>
                <td>{{ number_format($data->laba_rugi, 2, ',', '.') }}</td>
                <td>{{ $data->disetujui_oleh ?? '-' }}</td>
                <td>{{ $data->dibuat_oleh }}</td>
                <td>{{ $data->catatan ?? '-' }}</td>
                <td><span class="status {{ $data->status }}">{{ $data->status }}</span></td>
                <td>{{ $data->nomor_dokumen }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Sistem Laporan Keuangan
    </div>
</body>
</html>
