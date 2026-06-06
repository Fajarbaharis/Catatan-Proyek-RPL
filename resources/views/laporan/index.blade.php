<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Proyek - DevSpace | Catatan Proyek RPL</title>
    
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
            color: #1e293b;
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

        /* HEADER & ACTIONS */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .page-title h2 { color: #1e293b; font-size: 1.8rem; font-weight: 700; }
        .page-title p { color: #64748b; font-size: 0.9rem; }
        
        .header-actions { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        
        .btn-print { padding: 12px 24px; background: linear-gradient(135deg, #10b981 0%, #34d399 100%); border: none; border-radius: 12px; color: white; font-size: 0.9rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.3); display: flex; align-items: center; gap: 8px; }
        .btn-print:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(16, 185, 129, 0.4); }
        
        .btn-toggle-select { padding: 12px 20px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); border: none; border-radius: 12px; color: white; font-size: 0.85rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.25); display: flex; align-items: center; gap: 6px; }
        .btn-toggle-select:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35); }

        .selection-info {
            padding: 10px 18px;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #4338ca;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        /* REPORT CARD */
        .report-card {
            background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px);
            border-radius: 24px; padding: 40px;
            box-shadow: 0 20px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .report-header { text-align: center; margin-bottom: 35px; border-bottom: 2px dashed #e2e8f0; padding-bottom: 25px; }
        .report-header h3 { font-size: 1.6rem; font-weight: 800; color: #1e293b; letter-spacing: 0.5px; margin-bottom: 20px; text-transform: uppercase; }
        .student-info { display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; }
        .student-info p { font-size: 0.95rem; color: #334155; }
        .student-info strong { color: #1e293b; font-weight: 600; }

        /* TABLE - BORDER TIPIS (1px) */
        .table-responsive { overflow-x: auto; border: 1px solid #cbd5e1; margin-bottom: 40px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        thead { background: #f8fafc; }
        thead th { 
            padding: 12px 14px; 
            text-align: center; /* HEADER CENTER */
            font-size: 0.8rem; 
            font-weight: 700; 
            color: #1e293b; 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
            border: 1px solid #cbd5e1; 
        }
        tbody td { 
            padding: 12px 14px; 
            font-size: 0.85rem; 
            color: #1e293b; 
            border: 1px solid #cbd5e1;
            text-align: center; /* ISI CENTER */
        }
        /* Kolom Nama Proyek tetap kiri */
        tbody td:nth-child(3) {
            text-align: left;
        }
        tbody tr:hover { background: #f8fafc; }

        /* CHECKBOX */
        .checkbox-wrapper { display: flex; align-items: center; justify-content: center; }
        .custom-checkbox { width: 18px; height: 18px; cursor: pointer; accent-color: #6366f1; }

        /* STATUS TEXT */
        .status-text { font-weight: 600; color: #1e293b; font-size: 0.85rem; }

        /* FOOTER / SIGNATURE */
        .report-footer { display: flex; justify-content: flex-end; margin-top: 40px; }
        .signature { text-align: center; width: 220px; }
        .signature p { font-size: 0.9rem; color: #475569; }
        .signature .name { font-weight: 700; color: #1e293b; border-top: 2px solid #1e293b; padding-top: 5px; margin-top: 60px; }

        /* PRINT STYLES - FIXED */
        @page { 
            size: A4 landscape; 
            margin: 1cm; 
        }
        
        @media print {
            body { 
                background: white !important; 
                color: black !important; 
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            /* Sembunyikan semua elemen UI */
            body::before, body::after, .navbar, .page-header, .no-print { 
                display: none !important; 
            }
            .main-container { 
                padding: 0; margin: 0; max-width: 100%; 
            }
            .report-card { 
                box-shadow: none !important; border: none !important; 
                backdrop-filter: none !important; background: white !important; 
                padding: 0; border-radius: 0; 
            }
            .report-header { border-bottom: 2px solid #000; }
            .report-header h3 { color: #000 !important; }
            
            /* Tabel Full Width & Border Tipis Hitam */
            .table-responsive { 
                border: 1px solid #000 !important; 
                overflow: visible !important; 
            }
            table { width: 100% !important; }
            thead th, tbody td { 
                border: 1px solid #000 !important; 
                font-size: 10pt;
                padding: 8px 10px;
                text-align: center; /* HEADER & ISI CENTER SAAT PRINT */
            }
            /* Kolom Nama Proyek tetap kiri saat print */
            tbody td:nth-child(3) {
                text-align: left !important;
            }
            thead { background: #f0f0f0 !important; }
            
            /* Sembunyikan Kolom Checkbox (Kolom Pertama) */
            th:first-child, td:first-child { 
                display: none !important; 
            }

            /* HIDE ROWS YANG TIDAK DICENTANG */
            tbody tr:not(.checked) { 
                display: none !important; 
            }

            .status-text { color: #000 !important; font-weight: 600; }
            .signature .name { border-top: 2px solid #000; }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar-container { padding: 0 20px; } .navbar-logo { width: 130px; height: 38px; } .nav-link span { display: none; }
            .main-container { padding: 25px 15px; } .report-card { padding: 25px 20px; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .header-actions { width: 100%; flex-direction: column; }
            .btn-print, .btn-toggle-select { width: 100%; justify-content: center; }
            .selection-info { width: 100%; text-align: center; }
            .student-info { flex-direction: column; gap: 10px; align-items: flex-start; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar no-print">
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
        
        <!-- HEADER WITH ACTIONS -->
        <div class="page-header no-print">
            <div class="page-title">
                <h2>Laporan Proyek</h2>
                <p>Pilih proyek yang ingin dicetak dalam laporan</p>
            </div>
            <div class="header-actions">
                <div class="selection-info">
                    <i class="bi bi-info-circle"></i> <span id="selectedCount">0</span> proyek dipilih
                </div>
                <button type="button" class="btn-toggle-select" id="btnToggleSelect">
                    <i class="bi bi-check2-square"></i> Pilih Semua
                </button>
                <button onclick="printSelected()" class="btn-print">
                    <i class="bi bi-printer-fill"></i> Cetak Laporan
                </button>
            </div>
        </div>

        <!-- REPORT CARD -->
        <div class="report-card">
            <div class="report-header">
                <h3>LAPORAN CATATAN PROYEK SISWA RPL</h3>
                <div class="student-info">
                    <p><strong>Nama Siswa:</strong> {{ $userName }}</p>
                    <p><strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}</p>
                </div>
            </div>

            <div class="table-responsive">
                <table id="reportTable">
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">
                                <input type="checkbox" class="custom-checkbox" id="masterCheckbox">
                            </th>
                            <th style="width: 50px;">No</th>
                            <th>Nama Proyek</th>
                            <th>Jenis</th>
                            <th>Teknologi</th>
                            <th>Status</th>
                            <th>Tgl Mulai</th>
                            <th>Tgl Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proyek as $index => $item)
                            <tr class="project-row" data-id="{{ $item->id }}">
                                <td style="text-align: center;">
                                    <input type="checkbox" class="custom-checkbox project-checkbox" data-id="{{ $item->id }}">
                                </td>
                                <td><strong>{{ $index + 1 }}</strong></td>
                                <td>{{ $item->nama_proyek }}</td>
                                <td>{{ $item->jenis_proyek }}</td>
                                <td>{{ $item->teknologi }}</td>
                                <td>
                                    <span class="status-text">{{ $item->status_proyek }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</td>
                                <td>{{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                                    Tidak ada data proyek untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- SIGNATURE AREA -->
            <div class="report-footer">
                <div class="signature">
                    <p>{{ $tanggalCetak }}</p>
                    <p class="name">{{ $userName }}</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Include Footer (SweetAlert2) -->
    @include('partials.footer')

    <!-- CUSTOM SCRIPT FOR REPORT PAGE -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnToggle = document.getElementById('btnToggleSelect');
            const masterCheckbox = document.getElementById('masterCheckbox');
            const projectCheckboxes = document.querySelectorAll('.project-checkbox');
            const countDisplay = document.getElementById('selectedCount');
            
            let isAllSelected = false;

            // Fungsi Update Counter & Master Checkbox
            function updateState() {
                const checkedCount = document.querySelectorAll('.project-checkbox:checked').length;
                const totalCount = projectCheckboxes.length;
                
                countDisplay.textContent = checkedCount;
                
                // Update master checkbox visual
                if (checkedCount === totalCount && totalCount > 0) {
                    masterCheckbox.checked = true;
                    masterCheckbox.indeterminate = false;
                } else if (checkedCount > 0) {
                    masterCheckbox.checked = false;
                    masterCheckbox.indeterminate = true;
                } else {
                    masterCheckbox.checked = false;
                    masterCheckbox.indeterminate = false;
                }

                // Update tombol text
                if (checkedCount === totalCount && totalCount > 0) {
                    btnToggle.innerHTML = '<i class="bi bi-x-square"></i> Batalkan Pilihan';
                    isAllSelected = true;
                } else {
                    btnToggle.innerHTML = '<i class="bi bi-check2-square"></i> Pilih Semua';
                    isAllSelected = false;
                }
            }

            // Event: Tombol Pilih Semua / Batalkan
            btnToggle.addEventListener('click', function() {
                isAllSelected = !isAllSelected;
                
                projectCheckboxes.forEach(cb => {
                    cb.checked = isAllSelected;
                });
                
                updateState();
            });

            // Event: Master Checkbox di Header Tabel
            masterCheckbox.addEventListener('change', function() {
                projectCheckboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
                updateState();
            });

            // Event: Checkbox Individual
            projectCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateState);
            });

            // Initialize
            updateState();
        });

        // Fungsi Print
        function printSelected() {
            const checkedBoxes = document.querySelectorAll('.project-checkbox:checked');
            
            if (checkedBoxes.length === 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Belum Ada Proyek Dipilih',
                        text: 'Silakan centang minimal satu proyek.',
                        confirmButtonColor: '#6366f1'
                    });
                } else {
                    alert('Silakan centang minimal satu proyek.');
                }
                return;
            }

            // Reset semua row
            document.querySelectorAll('.project-row').forEach(row => {
                row.classList.remove('checked');
            });

            // Tambahkan class 'checked' HANYA ke row yang dicentang
            checkedBoxes.forEach(checkbox => {
                const row = checkbox.closest('.project-row');
                if (row) {
                    row.classList.add('checked');
                    console.log('Row checked:', row); // Debug
                }
            });

            // Trigger Print setelah delay kecil untuk memastikan class diterapkan
            setTimeout(() => {
                window.print();
                
                // Cleanup setelah print
                setTimeout(() => {
                    document.querySelectorAll('.project-row').forEach(row => {
                        row.classList.remove('checked');
                    });
                }, 1000);
            }, 100);
        }
    </script>
</body>
</html>