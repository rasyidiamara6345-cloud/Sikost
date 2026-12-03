<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kamar - SiKost</title>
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
            color: #263247;
            padding: 35px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #7b8495;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            background: #3157d5;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .card h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 16px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        th {
            color: #7b8495;
            font-size: 12px;
            text-transform: uppercase;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .tersedia {
            background: #e4f8ed;
            color: #18864b;
        }

        .terisi {
            background: #fff0dc;
            color: #c27a18;
        }

        .empty {
            text-align: center;
            color: #8992a2;
            padding: 35px;
        }

        .success {
            background: #e4f8ed;
            color: #18864b;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #fecaca;
}

        @media(max-width: 700px) {
            body {
                padding: 18px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Data Kamar</h1>
            <form action="{{ route('rooms.index') }}" method="GET"
    style="display: flex; gap: 10px; margin: 20px 0;">

    <input
        type="text"
        name="search"
        placeholder="Cari nomor kamar..."
        value="{{ $search ?? '' }}"
        style="padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; width: 280px;"
    >

    <button type="submit"
        style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer;">
        Cari
    </button>

    <a href="{{ route('rooms.index') }}"
        style="padding: 10px 20px; background: #eee; color: #333; border-radius: 8px; text-decoration: none;">
        Reset
    </a>
</form>
            <p>Kelola seluruh informasi kamar kos Anda.</p>
        </div>

        <a href="{{ route('rooms.create') }}" class="btn">
            + Tambah Kamar
        </a>
    </div>

    @if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="error">
        {{ session('error') }}
    </div>
@endif

    <div class="card">
        <h2>Daftar Kamar</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Kamar</th>
                    <th>Harga / Bulan</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rooms as $room)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $room->room_number }}</td>
                        <td>Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                        <td>{{ $room->facilities ?? '-' }}</td>
                        <td>
                            <span class="status {{ $room->status }}">
                                {{ ucfirst($room->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('rooms.edit', $room->id) }}">
                                Edit
                            </a>
                            |
                            <form action="{{ route('rooms.destroy', $room->id) }}"
                                  method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="color:red;border:none;background:none;cursor:pointer">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data kamar. Silakan tambahkan kamar baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
