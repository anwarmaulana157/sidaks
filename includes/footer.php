<?php
$s = $pdo->query("SELECT * FROM tb_pengaturan WHERE id = 1");
$set = $s->fetch();
$app_name = $set ? $set['nama_app'] : 'SIDAKS';
?>
            </div> <!-- End container-fluid -->
            </div> <!-- End content-wrapper -->
            
            <footer class="footer py-3 text-center text-muted" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 0.85rem; z-index: 10;">
                <p class="mb-0">&copy; <?= date('Y') ?> <strong><?= htmlspecialchars($app_name) ?></strong> (Sistem Informasi Dokumentasi dan Arsip). Hak Cipta Dilindungi.</p>
            </footer>
        </div> <!-- End main-content -->
    </div> <!-- End d-flex -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var currentUrl = window.location.href;
            var sidebarLinks = document.querySelectorAll('.sidebar a.nav-link');
            sidebarLinks.forEach(function(link) {
                if (currentUrl.includes(link.getAttribute('href'))) {
                    link.classList.add('active');
                }
            });
        });
        
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
</body>
</html>