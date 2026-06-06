<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Proyek - DevSpace | Catatan Proyek RPL</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 50%, #c7d2fe 100%);
            min-height: 100vh;
            position: relative;
        }

        body::before, body::after {
            content: ''; position: fixed; border-radius: 50%; z-index: 0;
        }
        body::before { width: 500px; height: 500px; background: rgba(99, 102, 241, 0.06); top: -150px; left: -150px; }
        body::after { width: 400px; height: 400px; background: rgba(139, 92, 246, 0.05); bottom: -100px; right: -100px; }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(15px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); border-bottom: 1px solid rgba(255, 255, 255, 0.6);
            padding: 15px 0; position: sticky; top: 0; z-index: 1000;
        }
        .navbar-container { max-width: 1200px; margin: 0 auto; padding: 0 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar-logo { width: 160px; height: 45px; display: flex; align-items: center; }
        .navbar-logo img { width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 2px 8px rgba(99, 102, 241, 0.15)); }
        .navbar-menu { display: flex; align-items: center; gap: 15px; }
        .nav-link { padding: 9px 18px; background: rgba(99, 102, 241, 0.08); border-radius: 10px; color: #4338ca; text-decoration: none; font-size: 0.88rem; font-weight: 600; transition: all 0.3s ease; display: flex; align-items: center; gap: 6px; }
        .nav-link:hover { background: rgba(99, 102, 241, 0.15); transform: translateY(-2px); }
        .btn-logout { padding: 9px 18px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border: none; border-radius: 10px; color: white; font-size: 0.88rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.25); display: flex; align-items: center; gap: 6px; }
        .btn-logout:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35); }

        /* MAIN CONTAINER */
        .main-container { max-width: 900px; margin: 0 auto; padding: 40px 30px; position: relative; z-index: 1; }

        /* PAGE HEADER */
        .page-header { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
        .back-button { width: 45px; height: 45px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #6366f1; text-decoration: none; font-size: 1.2rem; transition: all 0.3s ease; border: 1px solid rgba(255, 255, 255, 0.6); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); }
        .back-button:hover { background: #6366f1; color: white; transform: translateX(-3px); }
        .page-title { display: flex; align-items: center; gap: 15px; }
        .page-title-icon { width: 55px; height: 55px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3); }
        .page-title h2 { color: #1e293b; font-size: 1.7rem; font-weight: 700; margin-bottom: 3px; }
        .page-title p { color: #64748b; font-size: 0.88rem; }

        /* FORM CARD */
        .form-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); border-radius: 24px; padding: 45px 50px; box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.08); border: 1px solid rgba(255, 255, 255, 0.6); }

        /* FORM STYLES */
        .form-group { margin-bottom: 22px; }
        .form-label { display: block; color: #334155; font-weight: 600; font-size: 0.88rem; margin-bottom: 8px; }
        .form-label .required { color: #ef4444; margin-left: 2px; }
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.05rem; transition: all 0.3s ease; z-index: 1; }
        .input-wrapper.textarea-wrapper i { top: 18px; transform: none; }
        
        .form-control, .form-select {
            width: 100%; padding: 13px 16px 13px 46px; border: 2px solid #e2e8f0; border-radius: 12px;
            font-size: 0.92rem; font-family: 'Poppins', sans-serif; transition: all 0.3s ease;
            background-color: #f8fafc; color: #1e293b; appearance: none; -webkit-appearance: none;
        }
        .form-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236366f1' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 16px center; padding-right: 45px;
        }
        textarea.form-control { min-height: 110px; resize: vertical; padding-left: 46px; }
        .form-control:focus, .form-select:focus { outline: none; border-color: #6366f1; background-color: #ffffff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }
        .input-wrapper:focus-within i { color: #6366f1; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .invalid-feedback { display: block; color: #ef4444; font-size: 0.82rem; margin-top: 6px; padding-left: 4px; font-weight: 500; }

        /* FORM ACTIONS */
        .form-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 30px; padding-top: 25px; border-top: 1px solid #e2e8f0; }
        .btn { padding: 13px 28px; border: none; border-radius: 12px; font-size: 0.92rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-cancel { background: #f1f5f9; color: #475569; }
        .btn-cancel:hover { background: #e2e8f0; transform: translateY(-2px); }
        
        /* TOMBOL SIMPAN - WARNA DEFAULT INDIGO */
        .btn-submit { 
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); 
            color: white; 
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3); 
        }
        .btn-submit:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4); 
        }

        /* ALERT */
        .alert { padding: 13px 18px; border-radius: 12px; margin-bottom: 25px; font-size: 0.88rem; display: flex; align-items: center; gap: 10px; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .alert-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar-container { padding: 0 20px; } .navbar-logo { width: 130px; height: 38px; } .nav-link span { display: none; }
            .main-container { padding: 25px 20px; } .form-card { padding: 35px 25px; }
            .form-row { grid-template-columns: 1fr; gap: 0; } .page-title h2 { font-size: 1.3rem; }
            .form-actions { flex-direction: column-reverse; } .btn { width: 100%; justify-content: center; }
        }
        @media (max-width: 576px) {
            .navbar-menu { gap: 8px; } .nav-link, .btn-logout { padding: 7px 12px; font-size: 0.8rem; }
            .page-title-icon { width: 45px; height: 45px; font-size: 1.2rem; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('dashboard') }}" class="navbar-logo">
                <img src="{{ asset('images/logo-devspace.svg') }}" alt="DevSpace Logo">
            </a>
            <div class="navbar-menu">
                <a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span></a>
                <a href="{{ route('proyek.index') }}" class="nav-link"><i class="bi bi-folder2-open"></i> <span>Proyek</span></a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout btn-logout-confirm"><i class="bi bi-box-arrow-right"></i> <span>Keluar</span></button>
                </form>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        
        <!-- PAGE HEADER -->
        <div class="page-header">
            <a href="{{ route('proyek.index') }}" class="back-button">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div class="page-title">
                <div class="page-title-icon">
                    <i class="bi bi-pencil-fill"></i>
                </div>
                <div>
                    <h2>Edit Proyek</h2>
                    <p>Perbarui informasi proyek RPL Anda</p>
                </div>
            </div>
        </div>

        <!-- FORM CARD -->
        <div class="form-card">
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('proyek.update', $proyek->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Proyek -->
                <div class="form-group">
                    <label class="form-label" for="nama_proyek">
                        Nama Proyek <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-journal-text"></i>
                        <input 
                            type="text" 
                            class="form-control @error('nama_proyek') is-invalid @enderror" 
                            id="nama_proyek" 
                            name="nama_proyek" 
                            value="{{ old('nama_proyek', $proyek->nama_proyek) }}" 
                            placeholder="Contoh: Website E-Commerce Sekolah"
                            required
                        >
                    </div>
                    @error('nama_proyek')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Jenis Proyek & Teknologi -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="jenis_proyek">
                            Jenis Proyek <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-layers-fill"></i>
                            <select 
                                class="form-select @error('jenis_proyek') is-invalid @enderror" 
                                id="jenis_proyek" 
                                name="jenis_proyek" 
                                required
                            >
                                <option value="Web" {{ old('jenis_proyek', $proyek->jenis_proyek) == 'Web' ? 'selected' : '' }}>Web</option>
                                <option value="Mobile" {{ old('jenis_proyek', $proyek->jenis_proyek) == 'Mobile' ? 'selected' : '' }}>Mobile</option>
                                <option value="Desktop" {{ old('jenis_proyek', $proyek->jenis_proyek) == 'Desktop' ? 'selected' : '' }}>Desktop</option>
                                <option value="UI Design" {{ old('jenis_proyek', $proyek->jenis_proyek) == 'UI Design' ? 'selected' : '' }}>UI Design</option>
                            </select>
                        </div>
                        @error('jenis_proyek')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="teknologi">
                            Teknologi <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-cpu-fill"></i>
                            <input 
                                type="text" 
                                class="form-control @error('teknologi') is-invalid @enderror" 
                                id="teknologi" 
                                name="teknologi" 
                                value="{{ old('teknologi', $proyek->teknologi) }}" 
                                placeholder="Contoh: Laravel, Flutter"
                                required
                            >
                        </div>
                        @error('teknologi')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="form-group">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <div class="input-wrapper textarea-wrapper">
                        <i class="bi bi-card-text"></i>
                        <textarea 
                            class="form-control @error('deskripsi') is-invalid @enderror" 
                            id="deskripsi" 
                            name="deskripsi" 
                            placeholder="Tuliskan deskripsi singkat tentang proyek Anda..."
                        >{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
                    </div>
                    @error('deskripsi')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status Proyek -->
                <div class="form-group">
                    <label class="form-label" for="status_proyek">
                        Status Proyek <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-flag-fill"></i>
                        <select 
                            class="form-select @error('status_proyek') is-invalid @enderror" 
                            id="status_proyek" 
                            name="status_proyek" 
                            required
                        >
                            <option value="Perencanaan" {{ old('status_proyek', $proyek->status_proyek) == 'Perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                            <option value="Proses" {{ old('status_proyek', $proyek->status_proyek) == 'Proses' ? 'selected' : '' }}>Proses</option>
                            <option value="Revisi" {{ old('status_proyek', $proyek->status_proyek) == 'Revisi' ? 'selected' : '' }}>Revisi</option>
                            <option value="Selesai" {{ old('status_proyek', $proyek->status_proyek) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    @error('status_proyek')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tanggal Mulai & Tanggal Selesai -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="tanggal_mulai">
                            Tanggal Mulai <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-calendar-event"></i>
                            <input 
                                type="date" 
                                class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                                id="tanggal_mulai" 
                                name="tanggal_mulai" 
                                value="{{ old('tanggal_mulai', $proyek->tanggal_mulai) }}" 
                                required
                            >
                        </div>
                        @error('tanggal_mulai')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="tanggal_selesai">Tanggal Selesai</label>
                        <div class="input-wrapper">
                            <i class="bi bi-calendar-check"></i>
                            <input 
                                type="date" 
                                class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                id="tanggal_selesai" 
                                name="tanggal_selesai" 
                                value="{{ old('tanggal_selesai', $proyek->tanggal_selesai) }}"
                            >
                        </div>
                        @error('tanggal_selesai')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('proyek.index') }}" class="btn btn-cancel">
                        <i class="bi bi-x-circle"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-submit">
                        <i class="bi bi-check-circle-fill"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.footer')
</body>
</html>