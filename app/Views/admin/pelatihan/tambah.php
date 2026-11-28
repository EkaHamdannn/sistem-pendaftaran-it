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
                <span class="stat-icon-box stat-icon-indigo" style="width: 42px; height: 42px; font-size: 1.15rem;">
                    <i class="bi bi-plus-circle"></i>
                </span>
                <div>
                    <h1 class="h5 fw-bold text-dark mb-0">Tambah Pelatihan Baru</h1>
                    <p class="text-muted small mb-0">Lengkapi informasi jadwal, instruktur, dan kuota pelatihan IT.</p>
                </div>
            </div>

            <div class="card-body p-4">
                <?= $this->include('partials/flash_messages') ?>

                <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                <form action="<?= base_url('/admin/pelatihan/tambah') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Pelatihan <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>"
                               id="judul"
                               name="judul"
                               placeholder="Contoh: Belajar RESTful API dengan CodeIgniter 4"
                               value="<?= old('judul') ?>"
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
                               placeholder="Contoh: Eka Hamdan Rahmawan"
                               value="<?= old('instruktur') ?>"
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
                                   value="<?= old('tanggal') ?>"
                                   required>
                            <?php if (isset($errors['tanggal'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['tanggal']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="kuota" class="form-label">Kapasitas Kuota <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control <?= isset($errors['kuota']) ? 'is-invalid' : '' ?>"
                                   id="kuota"
                                   name="kuota"
                                   min="1"
                                   max="100"
                                   placeholder="1 - 100"
                                   value="<?= old('kuota') ?>"
                                   required>
                            <?php if (isset($errors['kuota'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['kuota']) ?></div>
                            <?php endif; ?>
                            <div class="form-text">Maksimal 100 peserta per pelatihan.</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time"
                                   class="form-control <?= isset($errors['jam_mulai']) ? 'is-invalid' : '' ?>"
                                   id="jam_mulai"
                                   name="jam_mulai"
                                   value="<?= old('jam_mulai') ?>"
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
                                   value="<?= old('jam_selesai') ?>"
                                   required>
                            <?php if (isset($errors['jam_selesai'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['jam_selesai']) ?></div>
                            <?php endif; ?>
                            <div class="form-text">Jam selesai harus lebih besar dari jam mulai.</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between gap-2 pt-3 border-top">
                        <a href="<?= base_url('/admin/pelatihan') ?>" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Pelatihan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
