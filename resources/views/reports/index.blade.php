<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - SiKost</title>

    <style>
        .print-button {
    background: #16a34a;
    color: white;
    border: none;
    padding: 11px 20px;
    border-radius: 8px;
    cursor: pointer;
}

@media print {
    body {
        background: white;
    }

    .filter, .back, button {
        display: none !important;
        <a href="{{ route('reports.pdf', ['month' => $month, 'year' => $year]) }}"
   style="
       display: inline-block;
       padding: 10px 18px;
       background: #dc2626;
       color: white;
       border-radius: 8px;
       text-decoration: none;
       font-weight: 600;
   ">
    ↓ Download PDF
</a>
    }



    .container {
        max-width: 100%;
        padding: 10px;
    }

    .stat, .card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #1e293b;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        h1 {
            font-size: 26px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-top: 6px;
        }

        .back {
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
        }

        .filter, .card {
            background: white;
            padding: 23px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px #00000008;
        }

        .filter form {
            display: flex;
            align-items: end;
            gap: 15px;
            flex-wrap: wrap;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        label {
            font-size: 13px;
            color: #64748b;
        }

        select, input {
            padding: 10px 13px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            min-width: 150px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            cursor: pointer;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat {
            background: white;
            padding: 22px;
            border-radius: 13px;
            box-shadow: 0 3px 12px #00000008;
        }

        .stat p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat h2 {
            font-size: 23px;
        }

        .income {
            color: #2563eb;
        }

        .paid {
            color: #16a34a;
        }

        .unpaid {
            color: #dc2626;
        }

        .card h3 {
            margin-bottom: 18px;
            font-size: 17px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-paid {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-unpaid {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 18px;
            }

            .header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <div>
            <h1>Laporan SiKost</h1>
            <p class="subtitle">Rekap pembayaran dan kondisi rumah kos</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>
    </header>

    <section class="filter">
        <form action="{{ route('reports.index') }}" method="GET">
            <div class="field">
                <label>Bulan</label>
                <select name="month">
                    @foreach (range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}"
                            {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Tahun</label>
                <input type="number" name="year" value="{{ $year }}" min="2000" max="2100">
            </div>

            <button type="submit">Tampilkan Laporan</button>
            <button type="button" onclick="window.print()" class="print-button">
    Cetak Laporan
</button>
        </form>
    </section>

    <section class="stats">
        <div class="stat">
            <p>Total Pendapatan</p>
            <h2 class="income">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </h2>
        </div>

        <div class="stat">
            <p>Pembayaran Lunas</p>
            <h2 class="paid">{{ $totalPaid }}</h2>
        </div>

        <div class="stat">
            <p>Belum Lunas</p>
            <h2 class="unpaid">{{ $totalUnpaid }}</h2>
        </div>

        <div class="stat">
            <p>Total Penghuni</p>
            <h2>{{ $totalTenants }}</h2>
        </div>
    </section>

    <section class="stats">
        <div class="stat">
            <p>Total Kamar</p>
            <h2>{{ $totalRooms }}</h2>
        </div>

        <div class="stat">
            <p>Kamar Terisi</p>
            <h2>{{ $occupiedRooms }}</h2>
        </div>

        <div class="stat">
            <p>Kamar Tersedia</p>
            <h2>{{ $availableRooms }}</h2>
        </div>
    </section>

    <section class="card">
        <h3>Rincian Pembayaran</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>Bulan</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $payment->tenant->name }}</td>
                            <td>{{ $payment->tenant->room->room_number }}</td>
                            <td>{{ $payment->month }}</td>
                            <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>
                                @if ($payment->status === 'lunas')
                                    <span class="badge badge-paid">Lunas</span>
                                @else
                                    <span class="badge badge-unpaid">Belum Lunas</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada pembayaran pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <footer class="footer">
        © {{ date('Y') }} SiKost - Sistem Informasi Pengelolaan Rumah Kos
    </footer>

</div>

</body>
</html>
