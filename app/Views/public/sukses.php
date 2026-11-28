<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="app-card">
            <div class="training-card-top-bar"></div>
            <div class="card-body p-4 p-md-5 text-center">
                <div class="mb-3">
                    <span class="success-icon-circle">
                        <i class="bi bi-check-lg"></i>
                    </span>
                </div>

                <h1 class="h3 fw-bold text-dark mb-1">Pendaftaran Berhasil!</h1>
                <p class="text-secondary mb-4">Terima kasih telah mendaftar. Data Anda telah berhasil dicatat oleh sistem.</p>

                <!-- Box Nomor Pendaftaran -->
                <div class="ticket-badge-box mb-4">
                    <div class="text-secondary small text-uppercase fw-bold mb-1">Nomor Tiket Pendaftaran</div>
                    <div class="display-6 fw-bold text-primary tabular-nums">
                        #<?= sprintf('%05d', $pendaftaran['id']) ?>
                    </div>
                </div>

                <!-- Rincian Pendaftaran -->
                <div class="text-start border rounded-4 p-4 mb-4 bg-white">
                    <h2 class="h6 fw-bold border-bottom pb-2 mb-3 text-dark">
                        <i class="bi bi-card-checklist text-primary me-2"></i>Rincian Peserta
                    </h2>

                    <div class="row gy-2 mb-3 small">
                        <div class="col-sm-4 text-muted">Nama Lengkap</div>
                        <div class="col-sm-8 fw-semibold text-dark"><?= esc($pendaftaran['nama']) ?></div>

                        <div class="col-sm-4 text-muted">Email</div>
                        <div class="col-sm-8 text-dark"><?= esc($pendaftaran['email']) ?></div>

                        <div class="col-sm-4 text-muted">Nomor WhatsApp/HP</div>
                        <div class="col-sm-8 text-dark tabular-nums"><?= esc($pendaftaran['nomor_hp']) ?></div>
                    </div>

                    <h2 class="h6 fw-bold border-bottom pb-2 mb-3 text-dark pt-2">
                        <i class="bi bi-mortarboard text-primary me-2"></i>Informasi Pelatihan
                    </h2>

                    <div class="row gy-2 small">
                        <div class="col-sm-4 text-muted">Pelatihan</div>
                        <div class="col-sm-8 fw-semibold text-primary"><?= esc($pendaftaran['judul_pelatihan']) ?></div>

                        <div class="col-sm-4 text-muted">Instruktur</div>
                        <div class="col-sm-8 text-dark"><?= esc($pendaftaran['instruktur']) ?></div>

                        <div class="col-sm-4 text-muted">Tanggal</div>
                        <div class="col-sm-8 text-dark tabular-nums"><?= date('d F Y', strtotime($pendaftaran['tanggal'])) ?></div>

                        <div class="col-sm-4 text-muted">Waktu</div>
                        <div class="col-sm-8 text-dark tabular-nums"><?= date('H.i', strtotime($pendaftaran['jam_mulai'])) ?> – <?= date('H.i', strtotime($pendaftaran['jam_selesai'])) ?> WIB</div>
                    </div>
                </div>

                <!-- Alert Catatan -->
                <div class="alert alert-warning app-alert text-start mb-4">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-info-circle-fill fs-5 flex-shrink-0 mt-1"></i>
                        <div class="small">
                            <strong>Penting:</strong> Simpan nomor pendaftaran ini (bisa difoto/screenshot) sebagai bukti kedatangan Anda. Mohon hadir 15 menit sebelum kegiatan dimulai.
                        </div>
                    </div>
                </div>

                <!-- Navigasi -->
                <div>
                    <a href="<?= base_url('/') ?>" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pelatihan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
