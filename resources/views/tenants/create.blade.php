<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penyewa - SiKost</title>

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

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1ea;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #3157d5;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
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
            background: #eef3ff;
            color: #3157d5;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Tambah Penyewa</h1>
        <p>Masukkan informasi penghuni rumah kos.</p>
    </div>

    <div class="card">

        @if($rooms->isEmpty())
            <div class="notice">
                Belum ada kamar tersedia. Tambahkan atau kosongkan kamar terlebih dahulu.
            </div>
        @else
            <form action="{{ route('tenants.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Pilih Kamar</label>

                    <select name="room_id">
                        <option value="">-- Pilih Nomor Kamar --</option>

                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}"
                                {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                Kamar {{ $room->room_number }} -
                                Rp {{ number_format($room->price, 0, ',', '.') }}/bulan
                            </option>
                        @endforeach
                    </select>

                    @error('room_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama penyewa">

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone"
                           value="{{ old('phone') }}"
                           placeholder="Contoh: 081234567890">

                    @error('phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email (Opsional)</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="Contoh: nama@email.com">

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address"
                              placeholder="Masukkan alamat penyewa">{{ old('address') }}</textarea>

                    @error('address')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Mulai Menyewa</label>
                    <input type="date" name="start_date"
                           value="{{ old('start_date') }}">

                    @error('start_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-save">
                        Simpan Penyewa
                    </button>

                    <a href="{{ route('tenants.index') }}" class="btn btn-back">
                        Kembali
                    </a>
                </div>

            </form>
        @endif

    </div>
</div>
</body>
</html>
