    <!-- Tag penutup untuk div #page-content-wrapper dari header/navbar/sidebar -->
    </div> 
</div> <!-- Akhir dari div #wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // JS Logic untuk Toggle Sidebar
    var el = document.getElementById("wrapper");
    var toggleButton = document.getElementById("menu-toggle");
    
    if(toggleButton) {
        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };
    }

    // Generic Live Search Functionality
    const searchInputs = document.querySelectorAll('.search-box');
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            let value = this.value.toLowerCase();
            // Cari tabel terdekat atau asumsikan ada 1 tabel utama
            let table = this.closest('.container-fluid').querySelector('.table');
            if(table) {
                let rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
                });
            }
        });
    });
</script>
</body> 
</html>
