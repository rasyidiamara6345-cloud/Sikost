<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - SiKost</title>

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

        .brand span { color: #60a5fa; }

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

        .topbar h1 { font-size: 25px; margin-bottom: 6px; }

        .subtitle { color: #64748b; font-size: 14px; }

        .admin {
            background: white;
            padding: 11px 18px;
            border-radius: 12px;
            font-size: 14px;
        }

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px #00000008;
        }

        .content-card h3 {
            margin-bottom: 20px;
        }

        .info {
            background: #f8fafc;
            padding: 17px;
            border-radius: 9px;
            line-height: 2;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 30px;
        }

        .logout {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #fee2e2;
            color: #dc2626;
            font-weight: 600;
            cursor: pointer;
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">Si<span>Kost</span></div>

    <div style="padding: 15px 0; margin-bottom: 20px; border-bottom: 1px solid #eee;">
        <strong>Admin SiKost</strong>
        <p style="font-size: 12px; color: #94a3b8; margin-top: 5px;">
            Administrator
        </p>
    </div>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}">▦ &nbsp; Dashboard</a>
        <a href="{{ route('rooms.index') }}">▣ &nbsp; Data Kamar</a>
        <a href="{{ route('tenants.index') }}">♙ &nbsp; Data Penghuni</a>
        <a href="{{ route('payments.index') }}">▤ &nbsp; Pembayaran</a>
        <a href="{{ route('reports.index') }}">▧ &nbsp; Laporan</a>
    </nav>

    <div class="menu-title">Pengaturan</div>

    <nav class="menu">
        <a href="{{ route('settings.index') }}" class="active">
            ⚙ &nbsp; Pengaturan
        </a>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 30px;">
            @csrf
            <button type="submit" class="logout">↪ Logout</button>
        </form>
    </nav>
</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Pengaturan</h1>
            <p class="subtitle">Informasi dan konfigurasi aplikasi SiKost</p>
        </div>

        <div class="admin">
            👤 Administrator
        </div>
    </header>

   
<section class="content-card">
    <h3>👤 Edit Profil Admin</h3>

    @if (session('success'))
        <div style="background: #dcfce7; color: #15803d; padding: 12px; border-radius: 8px; margin-bottom: 18px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 18px;">
            <ul style="padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('settings.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 18px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">
                Nama Admin
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name', auth()->user()->name) }}"
                required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;"
            >
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">
                Email Admin
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email', auth()->user()->email) }}"
                required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;"
            >
        </div>

        <button type="submit" style="
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        ">
            Simpan Perubahan
        </button>
    </form>
</section>


<section class="content-card">
    <h3>🔒 Ganti Password Admin</h3>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 18px;">
            <ul style="padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('settings.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 18px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">
                Password Lama
            </label>
            <input
                type="password"
                name="current_password"
                required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;"
            >
        </div>

        <div style="margin-bottom: 18px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">
                Password Baru
            </label>
            <input
                type="password"
                name="password"
                required
                minlength="8"
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;"
            >
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">
                Konfirmasi Password Baru
            </label>
            <input
                type="password"
                name="password_confirmation"
                required
                minlength="8"
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;"
            >
        </div>

        <button type="submit" style="
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        ">
            Perbarui Password
        </button>
    </form>
</section>


    <section class="content-card">
        <h3>⚙ Informasi Aplikasi</h3>

        <div class="info">
            <strong>Nama Aplikasi:</strong> SiKost<br>
            <strong>Versi:</strong> 1.0<br>
            <strong>Framework:</strong> Laravel 13<br>
            <strong>Database:</strong> SQLite<br>
            <strong>Deskripsi:</strong> Sistem Informasi Pengelolaan Rumah Kos Berbasis Web.
        </div>
    </section>

    <footer class="footer">
        © {{ date('Y') }} SiKost - Sistem Informasi Pengelolaan Rumah Kos
    </footer>

</main>

</body>
</html>
