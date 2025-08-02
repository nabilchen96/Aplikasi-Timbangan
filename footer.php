
        </div>
        <script src="<?= $base_url ?>DataTables/jquery.js"></script>
        <script src="<?= $base_url ?>bootstrap/bootstrap.bundle.min.js"></script>
        <script src="<?= $base_url ?>DataTables/datatables.min.js"></script>
        <script>
            new DataTable('#example', {
                 ordering: false
            });

            // Tambahkan class aktif saat halaman dimuat
            window.addEventListener('DOMContentLoaded', () => {
                document.getElementById("sidebar").classList.add("active-sidebar");
                document.getElementById("main-content").classList.add("active-main-content");
            });

            // Toggle button behavior
            document.getElementById("button-toggle").addEventListener("click", () => {
                document.getElementById("sidebar").classList.toggle("active-sidebar");
                document.getElementById("main-content").classList.toggle("active-main-content");
            });
        </script>
    </body>
</html>