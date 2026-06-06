<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Proyek - DevSpace | Catatan Proyek RPL</title>
    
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
        .main-container { max-width: 1200px; margin: 0 auto; padding: 40px 30px; position: relative; z-index: 1; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 20px; }
        .page-title { display: flex; align-items: center; gap: 15px; }
        .page-title-icon { width: 55px; height: 55px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3); }
        .page-title h2 { color: #1e293b; font-size: 1.8rem; font-weight: 700; margin-bottom: 3px; }
        .page-title p { color: #64748b; font-size: 0.9rem; }
        .btn-add { padding: 12px 24px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border: none; border-radius: 12px; color: white; font-size: 0.9rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3); display: flex; align-items: center; gap: 8px; text-decoration: none; }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4); }

        /* SEARCH BOX */
        .search-box { margin-bottom: 25px; }
        .search-wrapper { position: relative; max-width: 450px; }
        .search-wrapper i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.1rem; }
        .search-input { width: 100%; padding: 13px 18px 13px 50px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 0.92rem; font-family: 'Poppins', sans-serif; transition: all 0.3s ease; background-color: rgba(255, 255, 255, 0.85); color: #1e293b; }
        .search-input:focus { outline: none; border-color: #6366f1; background-color: #ffffff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }

        /* TOAST NOTIFICATION */
        .toast-notification {
            position: fixed; top: 30px; left: 50%; transform: translateX(-50%) translateY(-100px);
            z-index: 9999; background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white; padding: 16px 28px; border-radius: 14px;
            box-shadow: 0 10px 40px rgba(16, 185, 129, 0.4);
            display: flex; align-items: center; gap: 12px;
            font-size: 0.95rem; font-weight: 600; font-family: 'Poppins', sans-serif;
            opacity: 0; transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            pointer-events: none; max-width: 90%;
        }
        .toast-notification.show { transform: translateX(-50%) translateY(0); opacity: 1; pointer-events: auto; }
        .toast-notification i { font-size: 1.4rem; background: rgba(255, 255, 255, 0.25); width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .toast-progress { position: absolute; bottom: 0; left: 0; height: 4px; background: rgba(255, 255, 255, 0.5); border-radius: 0 0 14px 14px; animation: progressShrink 4s linear forwards; }
        @keyframes progressShrink { from { width: 100%; } to { width: 0%; } }

        /* TABLE CARD */
        .table-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); border-radius: 24px; padding: 30px; box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.08); border: 1px solid rgba(255, 255, 255, 0.6); }
        .table-responsive { overflow-x: auto; border-radius: 16px; border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; background: white; }
        thead { background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); }
        thead th { 
            padding: 16px 18px; 
            text-align: center; /* HEADER CENTER */
            font-size: 0.82rem; 
            font-weight: 700; 
            color: #475569; 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
            border-bottom: 2px solid #e2e8f0; 
            white-space: nowrap; 
        }
        tbody td { 
            padding: 16px 18px; 
            font-size: 0.88rem; 
            color: #334155; 
            border-bottom: 1px solid #f1f5f9;
            text-align: center; /* ISI CENTER */
        }
        /* Kolom Nama Proyek (kolom ke-2) tetap kiri */
        tbody td:nth-child(2) {
            text-align: center;
            font-weight: 600;
            color: #1e293b;
        }
        tbody tr { transition: all 0.2s ease; }
        tbody tr:hover { background: #f8fafc; }
        tbody tr:last-child td { border-bottom: none; }
        .project-tech { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; background: #eef2ff; color: #4338ca; border-radius: 6px; font-size: 0.8rem; font-weight: 500; }

        /* BADGES */
        .badge { padding: 6px 14px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .badge-perencanaan { background: #fef3c7; color: #92400e; }
        .badge-proses { background: #cffafe; color: #155e75; }
        .badge-revisi { background: #fce7f3; color: #9f1239; }
        .badge-selesai { background: #d1fae5; color: #065f46; }

        /* VIEW BUTTON */
        .btn-view { padding: 8px 16px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border: none; border-radius: 8px; color: white; font-size: 0.8rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 3px 10px rgba(99, 102, 241, 0.25); }
        .btn-view:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(99, 102, 241, 0.35); }

        /* MODAL OVERLAY */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            z-index: 2000; justify-content: center; align-items: center; padding: 20px;
            animation: fadeIn 0.3s ease;
            background-color: rgba(30, 41, 59, 0.7);
            background-image: 
                radial-gradient(circle, rgba(99, 102, 241, 0.4) 1.5px, transparent 1.5px),
                radial-gradient(circle, rgba(139, 92, 246, 0.2) 1.5px, transparent 1.5px);
            background-size: 24px 24px, 24px 24px;
            background-position: 0 0, 12px 12px;
            backdrop-filter: blur(3px);
        }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .modal-content {
            background: #ffffff; border-radius: 24px; max-width: 650px; width: 100%;
            max-height: 90vh; overflow-y: auto;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.1);
            animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideUp { from { transform: translateY(40px) scale(0.95); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }

        .modal-header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white;
            padding: 25px 30px; display: flex; justify-content: space-between; align-items: flex-start;
            border-radius: 24px 24px 0 0;
        }
        .modal-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 5px; }
        .modal-subtitle { font-size: 0.9rem; opacity: 0.9; font-weight: 400; }
        .modal-close { background: rgba(255, 255, 255, 0.2); border: none; width: 36px; height: 36px; border-radius: 10px; color: white; font-size: 1.3rem; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; }
        .modal-close:hover { background: rgba(255, 255, 255, 0.3); transform: rotate(90deg); }

        .modal-body { padding: 30px; }
        .detail-row { margin-bottom: 22px; }
        .detail-label { font-size: 0.78rem; color: #64748b; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .detail-value { font-size: 0.95rem; color: #1e293b; font-weight: 500; padding: 12px 16px; background: #f8fafc; border-radius: 10px; border-left: 4px solid #6366f1; }
        .detail-description { line-height: 1.7; white-space: pre-wrap; }

        .modal-footer { padding: 20px 30px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        
        .btn-modal { padding: 11px 22px; border: none; border-radius: 10px; font-size: 0.88rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 7px; text-decoration: none; }
        .btn-modal-secondary { background: #f1f5f9; color: #475569; }
        .btn-modal-secondary:hover { background: #e2e8f0; transform: translateY(-2px); }
        
        /* TOMBOL EDIT - WARNA BIRU */
        .btn-modal-edit { 
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%); 
            color: white; 
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); 
        }
        .btn-modal-edit:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 6px 18px rgba(59, 130, 246, 0.4); 
        }
        
        /* TOMBOL HAPUS - WARNA MERAH */
        .btn-modal-delete { 
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); 
            color: white; 
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); 
        }
        .btn-modal-delete:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.4); 
        }

        .modal-actions-right { display: flex; gap: 12px; }

        /* EMPTY STATE */
        .empty-state { text-align: center; padding: 70px 20px; }
        .empty-state-icon { width: 90px; height: 90px; background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .empty-state-icon i { font-size: 2.5rem; color: #6366f1; }
        .empty-state h4 { color: #1e293b; font-size: 1.2rem; font-weight: 700; margin-bottom: 8px; }
        .empty-state p { color: #64748b; font-size: 0.9rem; margin-bottom: 20px; }

        /* CUSTOM SWEETALERT2 - Z-INDEX LEBIH TINGGI DARI MODAL */
        .swal2-container {
            z-index: 9999 !important;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar-container { padding: 0 20px; } .navbar-logo { width: 130px; height: 38px; } .nav-link span { display: none; }
            .main-container { padding: 25px 20px; } .page-header { flex-direction: column; align-items: flex-start; } .btn-add { width: 100%; justify-content: center; }
            .table-card { padding: 20px 15px; } .page-title h2 { font-size: 1.4rem; } .search-wrapper { max-width: 100%; }
            .modal-header { padding: 20px; } .modal-body { padding: 20px; } .modal-footer { padding: 15px 20px; flex-direction: column; }
            .modal-actions-right { width: 100%; flex-direction: column; } .btn-modal { width: 100%; justify-content: center; }
            .toast-notification { top: 15px; padding: 14px 20px; font-size: 0.88rem; }
        }
        @media (max-width: 576px) { .navbar-menu { gap: 8px; } .nav-link, .btn-logout { padding: 7px 12px; font-size: 0.8rem; } }
    </style>
</head>
<body>

    <!-- TOAST NOTIFICATION -->
    @if(session('success'))
        <div class="toast-notification" id="successToast">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <div class="toast-progress"></div>
        </div>
    @endif

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('dashboard') }}" class="navbar-logo">
                <img src="{{ asset('images/logo-devspace.svg') }}" alt="DevSpace Logo">
            </a>
            <div class="navbar-menu">
                <a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span></a>
                <a href="{{ route('laporan.index') }}" class="nav-link"><i class="bi bi-file-earmark-text-fill"></i> <span>Laporan</span></a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout btn-logout-confirm"><i class="bi bi-box-arrow-right"></i> <span>Keluar</span></button>
                </form>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        <div class="page-header">
            <div class="page-title">
                <div class="page-title-icon"><i class="bi bi-folder2-open"></i></div>
                <div>
                    <h2>Daftar Proyek Saya</h2>
                    <p>Kelola semua proyek RPL yang telah Anda kerjakan</p>
                </div>
            </div>
            <a href="{{ route('proyek.create') }}" class="btn-add"><i class="bi bi-plus-circle-fill"></i> Tambah Proyek Baru</a>
        </div>

        <div class="search-box">
            <div class="search-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" class="search-input" id="searchInput" placeholder="Cari proyek berdasarkan nama, jenis, atau teknologi...">
            </div>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table id="projectsTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Proyek</th>
                            <th>Jenis</th>
                            <th>Teknologi</th>
                            <th>Status</th>
                            <th>Tgl Mulai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyek as $index => $item)
                            <tr data-project='@json($item)' data-id="{{ $item->id }}">
                                <td><strong>{{ $index + 1 }}</strong></td>
                                <td>{{ $item->nama_proyek }}</td>
                                <td>{{ $item->jenis_proyek }}</td>
                                <td><span class="project-tech"><i class="bi bi-cpu-fill"></i> {{ $item->teknologi }}</span></td>
                                <td>
                                    @if($item->status_proyek == 'Perencanaan') <span class="badge badge-perencanaan"><i class="bi bi-clipboard-check me-1"></i>{{ $item->status_proyek }}</span>
                                    @elseif($item->status_proyek == 'Proses') <span class="badge badge-proses"><i class="bi bi-gear-wide-connected me-1"></i>{{ $item->status_proyek }}</span>
                                    @elseif($item->status_proyek == 'Revisi') <span class="badge badge-revisi"><i class="bi bi-arrow-repeat me-1"></i>{{ $item->status_proyek }}</span>
                                    @elseif($item->status_proyek == 'Selesai') <span class="badge badge-selesai"><i class="bi bi-check-circle-fill me-1"></i>{{ $item->status_proyek }}</span>
                                    @else <span class="badge">{{ $item->status_proyek }}</span> @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</td>
                                <td>
                                    <button class="btn-view" onclick="showProjectDetail(this)"><i class="bi bi-eye-fill"></i> View</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                                        <h4>Belum ada proyek</h4>
                                        <p>Mulai tambahkan proyek pertama Anda untuk mendokumentasikan perjalanan RPL Anda!</p>
                                        <a href="{{ route('proyek.create') }}" class="btn-add"><i class="bi bi-plus-circle-fill"></i> Tambah Proyek Pertama</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL PROYEK -->
    <div class="modal-overlay" id="projectModal">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="modal-title" id="modalProjectName">Nama Proyek</div>
                    <div class="modal-subtitle" id="modalProjectType">Jenis Proyek</div>
                </div>
                <button class="modal-close" onclick="closeModal()"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">
                <div class="detail-row">
                    <div class="detail-label">Teknologi</div>
                    <div class="detail-value" id="modalTechnology">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status Proyek</div>
                    <div class="detail-value" id="modalStatus">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Mulai</div>
                    <div class="detail-value" id="modalStartDate">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Selesai</div>
                    <div class="detail-value" id="modalEndDate">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Deskripsi</div>
                    <div class="detail-value detail-description" id="modalDescription">-</div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-modal btn-modal-secondary" onclick="closeModal()"><i class="bi bi-x-circle"></i> Tutup</button>
                <div class="modal-actions-right">
                    <form action="" method="POST" id="modalDeleteForm" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-modal btn-modal-delete"><i class="bi bi-trash-fill"></i> Hapus</button>
                    </form>
                    <a href="" class="btn-modal btn-modal-edit" id="modalEditBtn"><i class="bi bi-pencil-fill"></i> Edit</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toast Notification
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('successToast');
            if (toast) {
                setTimeout(() => toast.classList.add('show'), 100);
                setTimeout(() => toast.classList.remove('show'), 4000);
            }
        });

        // Search Functionality
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('projectsTable');
        const rows = table.getElementsByTagName('tr');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                if (row.cells.length > 3) {
                    const projectName = row.cells[1].textContent.toLowerCase();
                    const projectType = row.cells[2].textContent.toLowerCase();
                    const technology = row.cells[3].textContent.toLowerCase();
                    if (projectName.includes(searchTerm) || projectType.includes(searchTerm) || technology.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            }
        });

        // Modal Functions
        function showProjectDetail(button) {
            const row = button.closest('tr');
            const projectData = JSON.parse(row.getAttribute('data-project'));
            const projectId = row.getAttribute('data-id');
            
            document.getElementById('modalProjectName').textContent = projectData.nama_proyek;
            document.getElementById('modalProjectType').textContent = projectData.jenis_proyek;
            document.getElementById('modalTechnology').textContent = projectData.teknologi;
            document.getElementById('modalStatus').textContent = projectData.status_proyek;
            document.getElementById('modalStartDate').textContent = formatDate(projectData.tanggal_mulai);
            document.getElementById('modalEndDate').textContent = projectData.tanggal_selesai ? formatDate(projectData.tanggal_selesai) : '-';
            document.getElementById('modalDescription').textContent = projectData.deskripsi || 'Tidak ada deskripsi';
            
            document.getElementById('modalEditBtn').href = `/proyek/${projectId}/edit`;
            document.getElementById('modalDeleteForm').action = `/proyek/${projectId}`;
            
            document.getElementById('projectModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('projectModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        function formatDate(dateString) {
            const options = { day: 'numeric', month: 'short', year: 'numeric' };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }

        document.getElementById('projectModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        // KONFIRMASI HAPUS MENGGUNAKAN SWEETALERT2
        document.addEventListener('DOMContentLoaded', function() {
            const deleteBtn = document.querySelector('.btn-modal-delete');
            if (deleteBtn) {
                deleteBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = document.getElementById('modalDeleteForm');
                    
                    Swal.fire({
                        title: 'Yakin ingin menghapus proyek ini?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        background: '#ffffff',
                        color: '#1e293b'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            }
        });
    </script>

    @include('partials.footer')
</body>
</html>