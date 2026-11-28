<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-3">
            <a href="<?= base_url('/admin/pelatihan') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelola Pelatihan
            </a>
        </div>

        <div class="app-card">
            <div class="card-header d-flex align-items-center gap-3">
                <span class="stat-icon-box stat-icon-cyan" style="width: 42px; height: 42px; font-size: 1.15rem;">
                    <i class="bi bi-pencil-square"></i>
                </span>
                <div>
                    <h1 class="h5 fw-bold text-dark mb-0">Ubah Data Pelatihan</h1>
                    <p class="text-muted small mb-0">Perbarui detail pelatihan atau sesuaikan kapasitas kuota peserta.</p>
                </div>
            </div>

            <div class="card-body p-4">
                <?= $this->include('partials/flash_messages') ?>

                <!-- Info Kuota & Peserta Saat Ini -->
                <div class="alert alert-info app-alert d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-info-circle-fill fs-5 mt-1 flex-shrink-0"></i>
                    <div class="small">
                        <div class="fw-bold mb-1">Informasi Kapasitas Kuota</div>
                        Saat ini terdapat <strong><?= esc($jumlah_terdaftar) ?> peserta aktif (Terdaftar)</strong>.
                        Kuota baru tidak boleh lebih kecil dari <strong><?= esc($jumlah_terdaftar) ?></strong>.
                        Sisa kuota akan otomatis dihitung ulang: <code>sisa_kuota = kuota_baru - <?= esc($jumlah_terdaftar) ?></code>.
                    </div>
                </div>

                <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                <form action="<?= base_url('/admin/pelatihan/ubah/' . $pelatihan['id']) ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Pelatihan <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>"
                               id="judul"
                               name="judul"
                               value="<?= old('judul', $pelatihan['judul']) ?>"
                               required>
                        <?php if (isset($errors['judul'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['judul']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="instruktur" class="form-label">Nama Instruktur <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control <?= isset($errors['instruktur']) ? 'is-invalid' : '' ?>"
                               id="instruktur"
                               name="instruktur"
                               value="<?= old('instruktur', $pelatihan['instruktur']) ?>"
                               required>
                        <?php if (isset($errors['instruktur'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['instruktur']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tanggal" class="form-label">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="date"
                                   class="form-control <?= isset($errors['tanggal']) ? 'is-invalid' : '' ?>"
                                   id="tanggal"
                                   name="tanggal"
                                   value="<?= old('tanggal', $pelatihan['tanggal']) ?>"
                                   required>
                            <?php if (isset($errors['tanggal'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['tanggal']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="kuota" class="form-label">Total Kuota Baru <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control <?= isset($errors['kuota']) ? 'is-invalid' : '' ?>"
                                   id="kuota"
                                   name="kuota"
                                   min="<?= max(1, $jumlah_terdaftar) ?>"
                                   max="100"
                                   value="<?= old('kuota', $pelatihan['kuota']) ?>"
                                   required>
                            <?php if (isset($errors['kuota'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['kuota']) ?></div>
                            <?php endif; ?>
                            <div class="form-text">Minimal <?= max(1, $jumlah_terdaftar) ?> (sesuai jumlah peserta terdaftar).</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time"
                                   class="form-control <?= isset($errors['jam_mulai']) ? 'is-invalid' : '' ?>"
                                   id="jam_mulai"
                                   name="jam_mulai"
                                   value="<?= old('jam_mulai', $pelatihan['jam_mulai']) ?>"
                                   required>
                            <?php if (isset($errors['jam_mulai'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['jam_mulai']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time"
                                   class="form-control <?= isset($errors['jam_selesai']) ? 'is-invalid' : '' ?>"
                                   id="jam_selesai"
                                   name="jam_selesai"
                                   value="<?= old('jam_selesai', $pelatihan['jam_selesai']) ?>"
                                   required>
                            <?php if (isset($errors['jam_selesai'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['jam_selesai']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between gap-2 pt-3 border-top">
                        <a href="<?= base_url('/admin/pelatihan') ?>" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check2-circle me-1"></i> Perbarui Pelatihan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
