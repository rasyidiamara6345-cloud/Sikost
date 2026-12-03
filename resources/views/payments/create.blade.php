<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembayaran - SiKost</title>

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
            max-width: 750px;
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

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1ea;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #3157d5;
        }

        .error {
            color: #d93025;
            font-size: 12px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-save {
            background: #3157d5;
            color: white;
        }

        .btn-back {
            background: #edf0f5;
            color: #263247;
        }

        .notice {
            padding: 15px;
            border-radius: 8px;
            background: #fff7ed;
            color: #9a3412;
            font-size: 14px;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Tambah Pembayaran</h1>
        <p>Masukkan informasi pembayaran sewa rumah kos.</p>
    </div>

    <div class="card">

        @if($tenants->isEmpty())
            <div class="notice">
                Belum ada data penyewa. Tambahkan penyewa terlebih dahulu.
            </div>

            <div class="actions">
                <a href="{{ route('tenants.create') }}" class="btn btn-save">
                    Tambah Penyewa
                </a>

                <a href="{{ route('payments.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>
        @else

            <form action="{{ route('payments.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Penyewa</label>

                    <select name="tenant_id">
                        <option value="">-- Pilih Penyewa --</option>

                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->id }}"
                                {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>
                                {{ $tenant->name }} - Kamar {{ $tenant->room->room_number }}
                            </option>
                        @endforeach
                    </select>

                    @error('tenant_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jumlah Pembayaran (Rp)</label>

                    <input type="number"
                           name="amount"
                           min="0.01"
                           step="0.01"
                           value="{{ old('amount') }}"
                           placeholder="Contoh: 750000">

                    @error('amount')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Pembayaran</label>

                    <input type="date"
                           name="payment_date"
                           value="{{ old('payment_date', date('Y-m-d')) }}">

                    @error('payment_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Bulan Pembayaran</label>

                    <select name="month">
                        <option value="">-- Pilih Bulan --</option>

                        @foreach([
                            'Januari', 'Februari', 'Maret', 'April',
                            'Mei', 'Juni', 'Juli', 'Agustus',
                            'September', 'Oktober', 'November', 'Desember'
                        ] as $month)
                            <option value="{{ $month }}"
                                {{ old('month') == $month ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>

                    @error('month')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Status Pembayaran</label>

                    <select name="status">
                        <option value="lunas"
                            {{ old('status', 'lunas') == 'lunas' ? 'selected' : '' }}>
                            Lunas
                        </option>

                        <option value="belum_lunas"
                            {{ old('status') == 'belum_lunas' ? 'selected' : '' }}>
                            Belum Lunas
                        </option>
                    </select>

                    @error('status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-save">
                        Simpan Pembayaran
                    </button>

                    <a href="{{ route('payments.index') }}" class="btn btn-back">
                        Kembali
                    </a>
                </div>

            </form>

        @endif

    </div>
</div>
</body>
</html>
