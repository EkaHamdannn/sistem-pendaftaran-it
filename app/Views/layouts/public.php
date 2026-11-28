<!DOCTYPE html>
<html lang="id">
<head>
    <?= $this->include('partials/head_assets') ?>
</head>
<body class="public-shell">

    <!-- Navbar Publik -->
    <nav class="navbar navbar-expand-lg public-navbar py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="<?= base_url('/') ?>">
                <span class="brand-mark">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                <div>
                    <span class="fw-bold text-dark d-block lh-1" style="font-size: 1.05rem;">Pelatihan IT</span>
                    <span class="text-muted" style="font-size: 0.72rem;">Portal Pendaftaran Resmi</span>
                </div>
            </a>

            <!-- Tombol Admin disembunyikan dari publik (hanya tampil jika admin sudah login) -->
            <?php if (session()->get('admin_logged_in')): ?>
                <div class="ms-auto">
                    <a href="<?= base_url('/admin') ?>" class="btn btn-outline-primary btn-sm px-3">
                        <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Konten Halaman -->
    <main class="container py-4 py-md-5 flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="public-footer py-4">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div>
                &copy; <?= date('Y') ?> <strong>Sistem Pendaftaran Pelatihan IT</strong>
            </div>
            <div class="text-muted small">
                Platform Pelatihan &amp; Pengembangan Kompetensi Teknologi Informasi
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
