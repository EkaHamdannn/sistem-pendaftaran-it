<!DOCTYPE html>
<html lang="id">
<head>
    <?= $this->include('partials/head_assets') ?>
</head>
<body>

    <div class="admin-wrapper">
        <!-- Mobile Backdrop -->
        <div class="admin-backdrop" id="adminBackdrop"></div>

        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi Admin">
            <div class="admin-sidebar-header">
                <a href="<?= base_url('/admin') ?>" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                    <span class="brand-mark">
                        <i class="bi bi-cpu-fill"></i>
                    </span>
                    <div>
                        <div class="fw-bold lh-sm" style="font-size: 0.95rem;">Pelatihan IT</div>
                        <div class="text-secondary" style="font-size: 0.72rem; color: #94a3b8 !important;">Admin Console</div>
                    </div>
                </a>
                <button type="button"
                        class="btn btn-sm text-light d-lg-none"
                        id="sidebarClose"
                        aria-label="Tutup menu navigasi">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <nav class="admin-sidebar-nav">
                <div class="sidebar-section-label">Menu Utama</div>
                <ul class="nav flex-column mb-4">
                    <li class="nav-item">
                        <a class="nav-link <?= (url_is('admin') || url_is('admin/')) ? 'active' : '' ?>"
                           href="<?= base_url('/admin') ?>">
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (url_is('admin/pelatihan*') || url_is('admin/peserta*')) ? 'active' : '' ?>"
                           href="<?= base_url('/admin/pelatihan') ?>">
                            <i class="bi bi-journal-code"></i>
                            <span>Kelola Pelatihan</span>
                        </a>
                    </li>
                </ul>

                <div class="sidebar-section-label">Tautan Cepat</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/') ?>">
                            <i class="bi bi-globe2"></i>
                            <span>Halaman Publik</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="admin-sidebar-footer">
                <a href="<?= base_url('/logout') ?>" class="nav-link text-danger-emphasis" style="color: #fca5a5 !important;">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="admin-main">
            <!-- Topbar -->
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button"
                            class="btn btn-outline-secondary btn-sm d-lg-none"
                            id="sidebarToggle"
                            aria-controls="adminSidebar"
                            aria-expanded="false"
                            aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="d-none d-sm-block">
                        <span class="text-muted small">Panel Administrasi</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <?php $adminUsername = session()->get('admin_username') ?? 'Admin'; ?>
                    <div class="admin-user-pill">
                        <span class="admin-avatar" aria-hidden="true"><?= esc(substr($adminUsername, 0, 1)) ?></span>
                        <span><?= esc($adminUsername) ?></span>
                    </div>
                    <a href="<?= base_url('/logout') ?>" class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        <span class="d-none d-sm-inline">Logout</span>
                    </a>
                </div>
            </header>

            <!-- Konten Utama -->
            <main class="admin-content">
                <div class="container-fluid px-0">
                    <?= $this->renderSection('content') ?>
                </div>
            </main>
        </div>
    </div>

    <?= $this->include('partials/confirm_modal') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
