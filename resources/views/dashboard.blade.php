<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DevSpace | Catatan Proyek RPL</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 50%, #c7d2fe 100%);
            min-height: 100vh;
            position: relative;
        }

        /* Decorative Background Circles */
        body::before {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            background: rgba(99, 102, 241, 0.06);
            border-radius: 50%;
            top: -150px;
            left: -150px;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            background: rgba(139, 92, 246, 0.05);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            z-index: 0;
        }

        /* NAVBAR - Glassmorphism Style */
        .navbar {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* LOGO DEVSPACE di Navbar */
        .navbar-logo {
            width: 160px;
            height: 45px;
            display: flex;
            align-items: center;
        }

        .navbar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 2px 8px rgba(99, 102, 241, 0.15));
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: rgba(99, 102, 241, 0.08);
            border-radius: 50px;
            color: #4338ca;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .navbar-user i {
            font-size: 1.2rem;
            color: #6366f1;
        }

        .navbar-user strong {
            font-weight: 600;
            color: #1e293b;
        }

        .btn-logout {
            padding: 10px 20px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 0.88rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.25);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
        }

        /* MAIN CONTAINER */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 30px;
            position: relative;
            z-index: 1;
        }

        /* HEADER SECTION dengan Logo Besar */
        .dashboard-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 24px;
            padding: 40px 50px;
            margin-bottom: 35px;
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.6);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-logo {
            width: 280px;
            height: 70px;
        }

        .header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 4px 12px rgba(99, 102, 241, 0.2));
        }

        .header-info {
            text-align: right;
        }

        .header-info .greeting {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 5px;
        }

        .header-info .user-name {
            color: #1e293b;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header-info .user-role {
            display: inline-block;
            padding: 5px 14px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* NAVIGATION CARDS */
        .nav-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .nav-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            border-radius: 18px;
            padding: 25px;
            text-align: center;
            text-decoration: none;
            color: #1e293b;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .nav-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.15);
            border-color: rgba(99, 102, 241, 0.2);
        }

        .nav-card i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 12px;
        }

        .nav-card h4 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .nav-card p {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* SUMMARY CARDS */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .summary-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 28px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.6);
            transition: all 0.3s ease;
        }

        .summary-card:hover {
            transform: translateY(-5px);
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .summary-card.total {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        }

        .summary-card.perencanaan {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        }

        .summary-card.proses {
            background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);
        }

        .summary-card.selesai {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }

        .summary-card-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            font-size: 1.5rem;
        }

        .summary-card-label {
            font-size: 0.9rem;
            font-weight: 500;
            opacity: 0.95;
            margin-bottom: 8px;
        }

        .summary-card-value {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1;
        }

        /* TABLE SECTION */
        .table-section {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .table-title-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            box-shadow: 0 6px 15px rgba(99, 102, 241, 0.25);
        }

        .table-title h3 {
            color: #1e293b;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .table-title p {
            color: #64748b;
            font-size: 0.85rem;
            margin-top: 2px;
        }

        .btn-add {
            padding: 11px 22px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }

        /* TABLE */
        .table-responsive {
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }

        thead th {
            padding: 16px 18px;
            text-align: left;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }

        tbody td {
            padding: 16px 18px;
            font-size: 0.9rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* BADGES */
        .badge {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-perencanaan {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-proses {
            background: #cffafe;
            color: #155e75;
        }

        .badge-revisi {
            background: #fce7f3;
            color: #9f1239;
        }

        .badge-selesai {
            background: #d1fae5;
            color: #065f46;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 15px;
        }

        .empty-state h4 {
            color: #64748b;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 0.9rem;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar-container {
                padding: 0 20px;
            }

            .navbar-logo {
                width: 130px;
                height: 38px;
            }

            .navbar-user {
                display: none;
            }

            .main-container {
                padding: 25px 20px;
            }

            .dashboard-header {
                padding: 30px 25px;
                flex-direction: column;
                text-align: center;
            }

            .header-logo {
                width: 220px;
                height: 55px;
            }

            .header-info {
                text-align: center;
            }

            .table-section {
                padding: 25px 20px;
            }

            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn-add {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .summary-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .summary-card {
                padding: 20px;
            }

            .summary-card-value {
                font-size: 2rem;
            }

            .nav-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <!-- Logo DevSpace di Navbar -->
            <a href="{{ route('dashboard') }}" class="navbar-logo">
                <img src="{{ asset('images/logo-devspace.svg') }}" alt="DevSpace Logo">
            </a>

            <!-- User Menu -->
            <div class="navbar-menu">
                <div class="navbar-user">
                    <i class="bi bi-person-circle"></i>
                    <span>Halo, <strong>{{ $userName }}</strong></span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout btn-logout-confirm">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        
        <!-- HEADER dengan Logo Besar -->
        <div class="dashboard-header">
            <div class="header-logo">
                <img src="{{ asset('images/logo-devspace.svg') }}" alt="DevSpace Logo">
            </div>
            <div class="header-info">
                <p class="greeting">Selamat datang kembali,</p>
                <h1 class="user-name">{{ $userName }}</h1>
                <span class="user-role">
                    <i class="bi bi-mortarboard-fill me-1"></i> Siswa RPL
                </span>
            </div>
        </div>

        <!-- NAVIGATION CARDS -->
        <div class="nav-cards">
            <a href="{{ route('proyek.index') }}" class="nav-card">
                <i class="bi bi-folder2-open"></i>
                <h4>Daftar Proyek</h4>
                <p>Kelola semua proyek Anda</p>
            </a>
            <a href="{{ route('proyek.create') }}" class="nav-card">
                <i class="bi bi-plus-circle"></i>
                <h4>Tambah Proyek</h4>
                <p>Buat proyek baru</p>
            </a>
            <a href="{{ route('laporan.index') }}" class="nav-card">
                <i class="bi bi-file-earmark-text"></i>
                <h4>Laporan</h4>
                <p>Cetak laporan proyek</p>
            </a>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="summary-cards">
            <div class="summary-card total">
                <div class="summary-card-icon">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <div class="summary-card-label">Total Proyek</div>
                <div class="summary-card-value">{{ $totalProyek }}</div>
            </div>
            <div class="summary-card perencanaan">
                <div class="summary-card-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div class="summary-card-label">Perencanaan</div>
                <div class="summary-card-value">{{ $totalPerencanaan }}</div>
            </div>
            <div class="summary-card proses">
                <div class="summary-card-icon">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
                <div class="summary-card-label">Proses / Revisi</div>
                <div class="summary-card-value">{{ $totalProsesRevisi }}</div>
            </div>
            <div class="summary-card selesai">
                <div class="summary-card-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="summary-card-label">Selesai</div>
                <div class="summary-card-value">{{ $totalSelesai }}</div>
            </div>
        </div>

        <!-- TABLE: 5 PROYEK TERBARU -->
        <div class="table-section">
            <div class="table-header">
                <div class="table-title">
                    <div class="table-title-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h3>5 Proyek Terbaru</h3>
                        <p>Proyek yang baru saja Anda kerjakan</p>
                    </div>
                </div>
                <a href="{{ route('proyek.create') }}" class="btn-add">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Proyek
                </a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Proyek</th>
                            <th>Jenis</th>
                            <th>Teknologi</th>
                            <th>Status</th>
                            <th>Tanggal Mulai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyekTerbaru as $index => $proyek)
                            <tr>
                                <td><strong>{{ $index + 1 }}</strong></td>
                                <td><strong>{{ $proyek->nama_proyek }}</strong></td>
                                <td>{{ $proyek->jenis_proyek }}</td>
                                <td>{{ $proyek->teknologi }}</td>
                                <td>
                                    @if($proyek->status_proyek == 'Perencanaan')
                                        <span class="badge badge-perencanaan">{{ $proyek->status_proyek }}</span>
                                    @elseif($proyek->status_proyek == 'Proses')
                                        <span class="badge badge-proses">{{ $proyek->status_proyek }}</span>
                                    @elseif($proyek->status_proyek == 'Revisi')
                                        <span class="badge badge-revisi">{{ $proyek->status_proyek }}</span>
                                    @elseif($proyek->status_proyek == 'Selesai')
                                        <span class="badge badge-selesai">{{ $proyek->status_proyek }}</span>
                                    @else
                                        <span class="badge">{{ $proyek->status_proyek }}</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($proyek->tanggal_mulai)->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h4>Belum ada proyek</h4>
                                        <p>Mulai tambahkan proyek pertama Anda!</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@include('partials.footer')
</body>
</html>