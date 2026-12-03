<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran - SiKost</title>
    <form action="{{ route('payments.index') }}" method="GET"
    style="display: flex; gap: 10px; margin: 20px 0; flex-wrap: wrap;">

    <input
        type="text"
        name="search"
        placeholder="Cari nama penghuni..."
        value="{{ $search ?? '' }}"
        style="padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; width: 230px;"
    >

    <select name="status"
        style="padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px;">

        <option value="">Semua Status</option>
        <option value="lunas" {{ ($status ?? '') == 'lunas' ? 'selected' : '' }}>
            Lunas
        </option>
        <option value="belum_lunas" {{ ($status ?? '') == 'belum_lunas' ? 'selected' : '' }}>
            Belum Lunas
        </option>
    </select>

    <button type="submit"
        style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer;">
        Filter
    </button>

    <a href="{{ route('payments.index') }}"
        style="padding: 10px 20px; background: #eee; color: #333; border-radius: 8px; text-decoration: none;">
        Reset
    </a>
</form>

    <a href="{{ route('dashboard') }}"
   style="display: inline-block; margin: 10px 0 15px; padding: 9px 16px;
   background: #eef2ff; color: #2563eb; border-radius: 8px;
   text-decoration: none; font-weight: 600;">
    ← Kembali ke Dashboard
</a>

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
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #7b8495;
            font-size: 14px;
        }

        .btn {
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-add {
            background: #3157d5;
            color: white;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            overflow-x: auto;
        }

        .success {
            background: #dcfce7;
            color: #15803d;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 13px;
        }

        th {
            color: #7b8495;
            background: #f8f9fc;
        }

        .badge {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
        }

        .paid {
            background: #dcfce7;
            color: #15803d;
        }

        .unpaid {
            background: #fee2e2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .btn-detail {
            background: #e0e7ff;
            color: #3157d5;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #7b8495;
        }

        .delete-form {
            display: inline;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Data Pembayaran</h1>
            <p class="subtitle">Kelola pembayaran sewa rumah kos.</p>
        </div>

        <a href="{{ route('payments.create') }}" class="btn btn-add">
            + Tambah Pembayaran
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>Kamar</th>
                    <th>Bulan</th>
                    <th>Tanggal Bayar</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $payment->tenant->name }}
                        </td>

                        <td>
                            {{ $payment->tenant->room->room_number }}
                        </td>

                        <td>{{ $payment->month }}</td>

                        <td>
                            {{ $payment->payment_date->format('d-m-Y') }}
                        </td>

                        <td>
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($payment->status === 'lunas')
                                <span class="badge paid">Lunas</span>
                            @else
                                <span class="badge unpaid">Belum Lunas</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('payments.show', $payment->id) }}"
                                   class="btn btn-detail">Detail</a>

                                <a href="{{ route('payments.edit', $payment->id) }}"
                                   class="btn btn-edit">Edit</a>

                                <form action="{{ route('payments.destroy', $payment->id) }}"
                                      method="POST"
                                      class="delete-form"
                                      onsubmit="return confirm('Yakin ingin menghapus pembayaran ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
</body>
</html>
