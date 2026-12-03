<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewa - SiKost</title>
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
            overflow-x: auto;
        }

        .card h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        .action a {
            text-decoration: none;
            color: #3157d5;
        }

        .delete-btn {
            color: #d93025;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
        }

        @media(max-width: 700px) {
            body {
                padding: 18px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<div class="container">

    @if (session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:18px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:18px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="header">
        <div>
            <h1>Data Penyewa</h1>
            <form action="{{ route('tenants.index') }}" method="GET"
    style="display: flex; gap: 10px; margin: 20px 0;">

    <input
        type="text"
        name="search"
        placeholder="Cari nama penghuni..."
        value="{{ $search ?? '' }}"
        style="padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; width: 280px;"
    >

    <button type="submit"
        style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer;">
        Cari
    </button>

    <a href="{{ route('tenants.index') }}"
        style="padding: 10px 20px; background: #eee; color: #333; border-radius: 8px; text-decoration: none;">
        Reset
    </a>
</form>
            <p>Kelola informasi penghuni rumah kos.</p>
        </div>

        <a href="{{ route('tenants.create') }}" class="btn">
            + Tambah Penyewa
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <h2>Daftar Penyewa</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>Nomor Telepon</th>
                    <th>Email</th>
                    <th>Nomor Kamar</th>
                    <th>Mulai Menyewa</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tenants as $tenant)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $tenant->name }}</td>
                        <td>{{ $tenant->phone }}</td>
                        <td>{{ $tenant->email ?? '-' }}</td>
                        <td>{{ $tenant->room->room_number }}</td>
                        <td>{{ $tenant->start_date->format('d-m-Y') }}</td>
                        <td class="action">
                            <a href="{{ route('tenants.show', $tenant->id) }}">Detail</a>
                            |
                            <a href="{{ route('tenants.edit', $tenant->id) }}">Edit</a>
                            |
                            <form action="{{ route('tenants.destroy', $tenant->id) }}"
                                  method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus penyewa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            
                            Belum ada data penyewa.
                            Silakan tambahkan penyewa baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
