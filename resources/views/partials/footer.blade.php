<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Cari semua tombol logout yang punya class 'btn-logout-confirm'
        const logoutButtons = document.querySelectorAll('.btn-logout-confirm');
        
        logoutButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Mencegah form langsung terkirim
                
                const form = this.closest('form'); // Ambil form tempat tombol ini berada
                
                // Tampilkan Popup SweetAlert2
                Swal.fire({
                    title: 'Yakin ingin keluar?',
                    text: "Anda harus login kembali untuk mengakses DevSpace.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#6366f1', // Warna Indigo (Sesuai tema DevSpace)
                    cancelButtonColor: '#94a3b8',  // Warna Abu-abu
                    confirmButtonText: 'Ya, Logout!',
                    cancelButtonText: 'Batal',
                    background: '#ffffff',
                    color: '#1e293b'
                }).then((result) => {
                    // Jika user klik "Ya, Logout!", baru form dikirim
                    if (result.isConfirmed) {
                        form.submit(); 
                    }
                });
            });
        });
    });
</script>