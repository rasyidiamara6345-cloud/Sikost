<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran - SiKost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            padding: 35px;
            color: #263247;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #7b8495;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .info-item label {
            display: block;
            color: #7b8495;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .info-item p {
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .divider {
            border: 0;
            border-top: 1px solid #edf0f5;
            margin: 28px 0;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .paid {
            background: #dcfce7;
            color: #15803d;
        }

        .unpaid {
            background: #fee2e2;
            color: #b91c1c;
        }

        .amount {
            color: #3157d5;
            font-size: 22px !important;
        }

        .actions {
            margin-top: 28px;
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-edit {
            background: #3157d5;
            color: white;
        }

        .btn-back {
            background: #edf0f5;
            color: #263247;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Detail Pembayaran</h1>
        <p>Informasi lengkap transaksi pembayaran kos.</p>
    </div>

    <div class="card">

        <h2 class="section-title">Informasi Transaksi</h2>

        <div class="info-grid">

            <div class="info-item">
                <label>Nama Penyewa</label>
                <p>{{ $payment->tenant->name }}</p>
            </div>

            <div class="info-item">
                <label>Nomor Kamar</label>
                <p>{{ $payment->tenant->room->room_number }}</p>
            </div>

            <div class="info-item">
                <label>Bulan Pembayaran</label>
                <p>{{ $payment->month }}</p>
            </div>

            <div class="info-item">
                <label>Tanggal Pembayaran</label>
                <p>{{ $payment->payment_date->format('d-m-Y') }}</p>
            </div>

            <div class="info-item">
                <label>Jumlah Pembayaran</label>
                <p class="amount">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </p>
            </div>

            <div class="info-item">
                <label>Status Pembayaran</label>

                @if($payment->status === 'lunas')
                    <span class="badge paid">Lunas</span>
                @else
                    <span class="badge unpaid">Belum Lunas</span>
                @endif
            </div>

        </div>

        <hr class="divider">

        <h2 class="section-title">Informasi Kamar</h2>

        <div class="info-grid">

            <div class="info-item">
                <label>Harga Sewa per Bulan</label>
                <p>
                    Rp {{ number_format($payment->tenant->room->price, 0, ',', '.') }}
                </p>
            </div>

            <div class="info-item">
                <label>Fasilitas Kamar</label>
                <p>{{ $payment->tenant->room->facilities ?: '-' }}</p>
            </div>

        </div>

        <div class="actions">
            <a href="{{ route('payments.edit', $payment->id) }}"
               class="btn btn-edit">
                Edit Pembayaran
            </a>

            <a href="{{ route('payments.index') }}"
               class="btn btn-back">
                Kembali
            </a>
        </div>

    </div>
</div>
</body>
</html>
