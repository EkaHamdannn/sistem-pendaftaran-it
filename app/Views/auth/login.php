<?php $this->setVar('title', 'Login Admin — Sistem Pendaftaran Pelatihan IT'); ?>
<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<div class="auth-split">
    <!-- Left Column: Tech Branding & Illustration -->
    <div class="col-lg-6 auth-brand-panel">
        <div class="auth-brand-glow"></div>

        <div class="position-relative" style="z-index: 1;">
            <a href="<?= base_url('/') ?>" class="d-inline-flex align-items-center gap-3 text-decoration-none text-white">
                <span class="brand-mark" style="width: 44px; height: 44px; font-size: 1.25rem;">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                <div>
                    <div class="fw-bold fs-5 lh-sm">Pelatihan IT</div>
                    <div class="small" style="color: #a5f3fc;">Portal Manajemen &amp; Pendaftaran</div>
                </div>
            </a>
        </div>

        <div class="position-relative my-auto py-4" style="z-index: 1; max-width: 480px;">
            <span class="hero-chip mb-3">
                <i class="bi bi-shield-lock-fill"></i>
                Akses Administrator Terproteksi
            </span>
            <h1 class="display-6 fw-bold mb-3" style="letter-spacing: -0.02em;">
                Kelola Pelatihan &amp; Peserta dalam Satu Konsol Terpadu
            </h1>
            <p class="mb-4" style="color: #cbd5e1;">
                Pantau jadwal pelatihan teknologi informasi, kapasitas kuota secara real-time, dan status pendaftaran peserta dengan cepat dan akurat.
            </p>

            <div class="d-grid gap-3">
                <div class="auth-feature-item">
                    <span class="auth-feature-icon">
                        <i class="bi bi-journal-code"></i>
                    </span>
                    <div>
                        <div class="fw-semibold">Manajemen Pelatihan &amp; Jadwal</div>
                        <div class="small" style="color: #cbd5e1;">Atur materi, instruktur, waktu pelaksanaan, dan kuota kelas.</div>
                    </div>
                </div>
                <div class="auth-feature-item">
                    <span class="auth-feature-icon">
                        <i class="bi bi-people-fill"></i>
                    </span>
                    <div>
                        <div class="fw-semibold">Monitoring Peserta Real-Time</div>
                        <div class="small" style="color: #cbd5e1;">Lihat daftar pendaftar aktif dan kelola pembatalan dengan aman.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="position-relative small" style="z-index: 1; color: #94a3b8;">
            &copy; <?= date('Y') ?> Sistem Pendaftaran Pelatihan IT
        </div>
    </div>

    <!-- Right Column: Login Form -->
    <div class="auth-form-panel">
        <div class="auth-card">
            <div class="mb-4">
                <div class="d-flex align-items-center gap-2 d-lg-none mb-3">
                    <span class="brand-mark">
                        <i class="bi bi-mortarboard-fill"></i>
                    </span>
                    <span class="fw-bold text-dark">Pelatihan IT</span>
                </div>
                <h2 class="h4 fw-bold text-dark mb-1">Login Admin</h2>
                <p class="text-muted small mb-0">Masuk dengan akun administrator Anda untuk mengakses panel kelola.</p>
            </div>

            <?= $this->include('partials/flash_messages') ?>

            <form action="<?= base_url('/login') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text"
                               class="form-control"
                               id="username"
                               name="username"
                               value="<?= old('username') ?>"
                               placeholder="Masukkan username"
                               autocomplete="username"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>
                        <button type="button"
                                class="btn btn-outline-secondary"
                                data-toggle-password="password"
                                aria-label="Tampilkan password"
                                aria-pressed="false">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <a href="<?= base_url('/') ?>" class="text-decoration-none text-secondary small fw-medium">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke halaman utama
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
