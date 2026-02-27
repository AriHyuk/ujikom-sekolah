    <!-- Tag penutup untuk div #page-content-wrapper dari header/navbar/sidebar -->
    </div> 
</div> <!-- Akhir dari div #wrapper -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    // JS Logic untuk Toggle Sidebar
    var el = document.getElementById("wrapper");
    var toggleButton = document.getElementById("menu-toggle");
    
    if(toggleButton) {
        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };
    }

    $(document).ready(function() {
        // Initialize DataTables
        $('.datatable').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: true,
            pageLength: 10
        });

        // SweetAlert2 Config for global Delete buttons
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });

        // Toastr Global Config
        toastr.options = { "positionClass": "toast-top-right", "timeOut": "3000" };
        
        <?php if(isset($_GET['pesan'])): ?>
            let pesan = "<?= htmlspecialchars($_GET['pesan']) ?>";
            if(pesan === 'simpan'){ toastr.success('Data berhasil ditambahkan!'); }
            else if(pesan === 'update'){ toastr.info('Data berhasil diperbarui!'); }
            else if(pesan === 'hapus'){ toastr.warning('Data telah dihapus!'); }
            else if(pesan === 'error'){ toastr.error('Terjadi kesalahan saat memproses data!'); }
        <?php endif; ?>
    }));
</script>
</body> 
</html>
