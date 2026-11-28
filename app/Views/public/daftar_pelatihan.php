<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="public-hero mb-4 mb-md-5">
    <div class="public-hero-content row align-items-center g-4">
        <div class="col-lg-8">
            <span class="hero-chip mb-3">
                <i class="bi bi-cpu"></i>
                Program Pengembangan Kompetensi IT
            </span>
            <h1 class="display-6 fw-bold mb-2" style="letter-spacing: -0.02em;">
                Katalog Pelatihan IT yang Tersedia
            </h1>
            <p class="mb-0" style="color: #e2e8f0; max-width: 620px;">
                Pilih jadwal pelatihan teknologi informasi sesuai minat Anda dan lakukan pendaftaran secara langsung selama kuota masih tersedia.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-inline-flex align-items-center gap-3 px-4 py-3 rounded-4" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18);">
                <i class="bi bi-calendar2-check fs-2" style="color: #67e8f9;"></i>
                <div class="text-start">
                    <div class="small" style="color: #cbd5e1;">Total Jadwal</div>
                    <div class="fs-4 fw-bold tabular-nums"><?= count($pelatihan ?? []) ?> Pelatihan</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->include('partials/flash_messages') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="h4 fw-bold text-dark mb-1">Daftar Jadwal Pelatihan</h2>
        <p class="text-muted small mb-0">Diurutkan berdasarkan tanggal dan jam pelaksanaan terdekat.</p>
    </div>
</div>

<?php if (empty($pelatihan)): ?>
    <div class="app-card empty-state">
        <div class="empty-state-icon">
            <i class="bi bi-calendar-x"></i>
        </div>
        <h3 class="h5 fw-bold text-dark mb-1">Belum Ada Jadwal Pelatihan</h3>
        <p class="text-muted mb-0">Tidak ada jadwal pelatihan yang tersedia saat ini. Silakan periksa kembali nanti.</p>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($pelatihan as $item): ?>
            <?php
                $isTersedia = ($item['status'] === 'Tersedia' && (int) $item['sisa_kuota'] > 0);
                $kuotaTotal = max(1, (int) $item['kuota']);
                $terisi     = max(0, $kuotaTotal - (int) $item['sisa_kuota']);
                $persen     = min(100, (int) round(($terisi / $kuotaTotal) * 100));
            ?>
            <div class="col-md-6 col-lg-4">
                <article class="app-card app-card-hover h-100 d-flex flex-column">
                    <div class="training-card-top-bar <?= $isTersedia ? '' : 'is-full' ?>"></div>

                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <?php if ($isTersedia): ?>
                                <span class="status-pill status-pill-success">TERSEDIA</span>
                            <?php else: ?>
                                <span class="status-pill status-pill-danger">PENUH</span>
                            <?php endif; ?>
                            <span class="small text-muted tabular-nums">
                                Kuota <?= esc($item['kuota']) ?>
                            </span>
                        </div>

                        <h3 class="h5 fw-bold text-dark mb-3"><?= esc($item['judul']) ?></h3>

                        <div class="d-grid gap-2 mb-4">
                            <div class="training-meta-item">
                                <i class="bi bi-person-badge"></i>
                                <div>
                                    <span class="text-muted">Instruktur:</span>
                                    <span class="fw-medium text-dark"><?= esc($item['instruktur']) ?></span>
                                </div>
                            </div>
                            <div class="training-meta-item tabular-nums">
                                <i class="bi bi-calendar3"></i>
                                <div>
                                    <span class="text-muted">Tanggal:</span>
                                    <span class="fw-medium text-dark"><?= date('d F Y', strtotime($item['tanggal'])) ?></span>
                                </div>
                            </div>
                            <div class="training-meta-item tabular-nums">
                                <i class="bi bi-clock"></i>
                                <div>
                                    <span class="text-muted">Waktu:</span>
                                    <span class="fw-medium text-dark"><?= date('H.i', strtotime($item['jam_mulai'])) ?> – <?= date('H.i', strtotime($item['jam_selesai'])) ?> WIB</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center small mb-2 tabular-nums">
                                <span class="text-muted fw-medium">Sisa Kuota</span>
                                <span class="fw-bold <?= $isTersedia ? 'text-success' : 'text-danger' ?>">
                                    <?= esc($item['sisa_kuota']) ?> / <?= esc($item['kuota']) ?> tempat
                                </span>
                            </div>
                            <div class="quota-bar w-100 mb-3" style="margin: 0;">
                                <div class="quota-bar-fill <?= $isTersedia ? '' : 'is-full' ?>" style="width: <?= $persen ?>%;"></div>
                            </div>

                            <?php if ($isTersedia): ?>
                                <a href="<?= base_url('daftar/' . $item['id']) ?>" class="btn btn-primary w-100 py-2">
                                    Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            <?php else: ?>
                                <button type="button" class="btn btn-secondary w-100 py-2" disabled>
                                    <i class="bi bi-lock me-1"></i> Pendaftaran Ditutup
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
