<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SiKost</title>

    <style>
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

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 28px 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 45px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 20px 12px 12px;
        }

        .menu a {
            display: block;
            padding: 13px 15px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
        }

        .admin {
            background: white;
            padding: 11px 18px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
            font-size: 14px;
        }

        .welcome {
            background: linear-gradient(120deg, #1d4ed8, #3b82f6);
            color: white;
            padding: 27px 30px;
            border-radius: 15px;
            margin-bottom: 27px;
        }

        .welcome h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #dbeafe;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            box-shadow: 0 3px 12px #00000008;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 11px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .blue { background: #dbeafe; }
        .green { background: #dcfce7; }
        .orange { background: #ffedd5; }
        .purple { background: #f3e8ff; }

        .stat-card p {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat-card h2 {
            font-size: 26px;
        }

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 3px 12px #00000008;
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .card-heading h3 {
            font-size: 17px;
        }

        .card-heading span {
            font-size: 12px;
            color: #64748b;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            font-size: 12px;
            color: #64748b;
            background: #f8fafc;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .paid {
            background: #dcfce7;
            color: #15803d;
        }

        .unpaid {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 35px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu-title {
                display: none;
            }

            .menu a {
                margin: 0;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .topbar {
                gap: 15px;
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
    <div class="brand">Si<span>Kost</span></div>
    <div style="padding: 15px 0; margin-bottom: 20px; border-bottom: 1px solid #eee;">
    <strong>Admin SiKost</strong>
    <p style="font-size: 12px; color: #888; margin-top: 5px;">
        Administrator
    </p>
</div>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}" class="active">
            ▦ &nbsp; Dashboard
        </a>

        <a href="{{ route('rooms.index') }}">
            ▣ &nbsp; Data Kamar
        </a>

        <a href="{{ route('tenants.index') }}">
            ♙ &nbsp; Data Penghuni
        </a>
        

        <a href="{{ route('payments.index') }}">
            ▤ &nbsp; Pembayaran
        </a>

        <a href="{{ route('reports.index') }}">▧ &nbsp; Laporan</a>
    </nav>

    <div class="menu-title">Pengaturan</div>

    <nav class="menu">
        <a href="{{ route('settings.index') }}">
    ⚙ &nbsp; Pengaturan
</a>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 30px;">
    @csrf
    <button type="submit" style="
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #fee2e2;
        color: #dc2626;
        font-weight: 600;
        cursor: pointer;
    ">
        ↪ Logout
    </button>
</form>
    </nav>
</aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p class="subtitle">Ringkasan pengelolaan rumah kos Anda</p>
            </div>

            <div class="admin">
                👤 Administrator
            </div>
        </header>

        <section class="welcome">
            <h2>Selamat Datang di SiKost! 👋</h2>
            <p>Kelola kamar, penghuni, dan pembayaran kos dengan lebih mudah.</p>
        </section>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon blue">🏠</div>
                <p>Total Kamar</p>
                <h2>{{ $totalRooms }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">🟢</div>
                <p>Kamar Tersedia</p>
                <h2>{{ $availableRooms }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">🔑</div>
                <p>Kamar Terisi</p>
                <h2>{{ $occupiedRooms }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">👥</div>
                <p>Total Penghuni</p>
                <h2>{{ $totalTenants }}</h2>
            </div>

        </section>

        <div style="
    background: white;
    padding: 25px;
    border-radius: 15px;
    margin: 25px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
">
    <h3 style="margin-bottom: 20px; color: #1e293b;">
        Grafik Pemasukan Bulanan
    </h3>

    <div style="height: 320px;">
        <canvas id="incomeChart"></canvas>
    </div>
</div>

        <section class="content-card">

            <div class="card-heading">
                <h3>Pembayaran Terbaru</h3>
                <span>5 transaksi terakhir</span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Penghuni</th>
                            <th>Nomor Kamar</th>
                            <th>Bulan</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentPayments as $payment)
                            <tr>
                                <td>{{ $payment->tenant->name }}</td>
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
                                    @if ($payment->status === 'lunas')
                                        <span class="status paid">Lunas</span>
                                    @else
                                        <span class="status unpaid">Belum Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada data pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

        <section class="content-card" style="margin-top: 22px;">
            <div class="card-heading">
                <h3>Total Pembayaran Lunas</h3>
                <span>Akumulasi seluruh transaksi lunas</span>
            </div>

            <h2 style="color: #2563eb; font-size: 28px;">
                Rp {{ number_format($totalPayments, 0, ',', '.') }}
            </h2>
        </section>

        <footer class="footer">
            © {{ date('Y') }} SiKost - Sistem Informasi Pengelolaan Rumah Kos
        </footer>

    </main>

</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('incomeChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pemasukan (Rp)',
                data: @json($chartData),
                backgroundColor: '#3b82f6',
                borderRadius: 8,
                barThickness: 25
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
</html>
