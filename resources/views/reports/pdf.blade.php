<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SiKost</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
            color: #666;
        }

        .summary {
            margin-bottom: 20px;
            padding: 12px;
            background: #f1f5f9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN PEMBAYARAN SIKOST</h2>

    <div class="subtitle">
        Periode {{ $month }}/{{ $year }}
    </div>

    <div class="summary">
        <strong>Total Pemasukan:</strong>
        Rp {{ number_format($totalIncome, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penghuni</th>
                <th>Nomor Kamar</th>
                <th>Bulan</th>
                <th>Tanggal Bayar</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->tenant->name ?? '-' }}</td>
                    <td>{{ $payment->tenant->room->room_number ?? '-' }}</td>
                    <td>{{ $payment->month }}</td>
                    <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td>{{ $payment->status == 'lunas' ? 'Lunas' : 'Belum Lunas' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">
                        Tidak ada data pembayaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d-m-Y H:i') }}<br>
        Sistem Informasi Pengelolaan Rumah Kos - SiKost
    </div>

</body>
</html>