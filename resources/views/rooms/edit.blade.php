<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - SiKost</title>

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
            max-width: 700px;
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
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Edit Kamar</h1>
        <p>Perbarui informasi kamar kos.</p>
    </div>

    <div class="card">

        <form action="{{ route('rooms.update', $room->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nomor Kamar</label>
                <input type="text" name="room_number"
                       value="{{ old('room_number', $room->room_number) }}">

                @error('room_number')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga per Bulan (Rp)</label>
                <input type="number" name="price"
                       value="{{ old('price', $room->price) }}"
                       min="0">

                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Fasilitas Kamar</label>
                <textarea name="facilities">{{ old('facilities', $room->facilities) }}</textarea>

                @error('facilities')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Status Kamar</label>
                <select name="status">
                    <option value="tersedia" {{ old('status', $room->status) == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="terisi" {{ old('status', $room->status) == 'terisi' ? 'selected' : '' }}>
                        Terisi
                    </option>
                </select>

                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('rooms.index') }}" class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>
</body>
</html>
