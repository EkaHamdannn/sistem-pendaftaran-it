<?php $this->setVar('title', 'Dashboard — Admin Panel'); ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Dashboard</h1>
        <p class="text-secondary mb-0">
            Selamat datang kembali, <strong class="text-dark"><?= esc($admin_username) ?></strong>. Berikut ringkasan data sistem pelatihan IT.
        </p>
    </div>
    <a href="<?= base_url('/admin/pelatihan/tambah') ?>" class="btn btn-primary px-3 py-2">
        <i class="bi bi-plus-circle me-1"></i> Tambah Pelatihan
    </a>
</div>

<?= $this->include('partials/flash_messages') ?>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <!-- Card: Total Pelatihan -->
    <div class="col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Total Pelatihan</div>
                    <div class="stat-value tabular-nums"><?= esc($total_pelatihan) ?></div>
                </div>
                <span class="stat-icon-box stat-icon-indigo">
                    <i class="bi bi-journal-code"></i>
                </span>
            </div>
            <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between">
                <span class="text-muted small">Program pelatihan terdaftar</span>
                <a href="<?= base_url('/admin/pelatihan') ?>" class="text-primary text-decoration-none small fw-semibold">
                    Kelola <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Card: Total Peserta Aktif -->
    <div class="col-md-6 col-xl-4">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Peserta Terdaftar</div>
                    <div class="stat-value tabular-nums"><?= esc($total_peserta) ?></div>
                </div>
                <span class="stat-icon-box stat-icon-emerald">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
            <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between">
                <span class="text-muted small">Peserta berstatus aktif</span>
                <span class="status-pill status-pill-success">Aktif</span>
            </div>
        </div>
    </div>

    <!-- Card: Jadwal Pelaksanaan -->
    <div class="col-md-12 col-xl-4">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Jadwal Pelatihan</div>
                    <div class="stat-value tabular-nums"><?= esc($total_pelatihan) ?></div>
                </div>
                <span class="stat-icon-box stat-icon-cyan">
                    <i class="bi bi-calendar2-week-fill"></i>
                </span>
            </div>
            <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between">
                <span class="text-muted small">Sesi terjadwal pada sistem</span>
                <a href="<?= base_url('/admin/pelatihan') ?>" class="text-primary text-decoration-none small fw-semibold">
                    Lihat Jadwal <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Card -->
<div class="app-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1">Akses Cepat Administrasi</h2>
            <p class="text-secondary small mb-0">Pilih aksi di bawah ini untuk mengelola jadwal pelatihan dan pendaftar.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('/admin/pelatihan') ?>" class="btn btn-outline-primary">
                <i class="bi bi-table me-1"></i> Daftar Pelatihan &amp; Peserta
            </a>
            <a href="<?= base_url('/admin/pelatihan/tambah') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Buat Pelatihan Baru
            </a>
            <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-box-arrow-up-right me-1"></i> Halaman Publik
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
