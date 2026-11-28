<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-3">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pelatihan
            </a>
        </div>

        <!-- Detail Singkat Pelatihan -->
        <div class="app-card mb-4">
            <div class="training-card-top-bar"></div>
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <span class="status-pill status-pill-info">Informasi Pelatihan Dipilih</span>
                    <span class="status-pill status-pill-success tabular-nums">
                        Sisa <?= esc($pelatihan['sisa_kuota']) ?> tempat
                    </span>
                </div>

                <h1 class="h4 fw-bold text-primary mb-3"><?= esc($pelatihan['judul']) ?></h1>

                <div class="row g-3 text-secondary small">
                    <div class="col-sm-6">
                        <div class="training-meta-item">
                            <i class="bi bi-person-badge"></i>
                            <div>
                                <div class="text-muted">Instruktur</div>
                                <div class="fw-semibold text-dark"><?= esc($pelatihan['instruktur']) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="training-meta-item tabular-nums">
                            <i class="bi bi-calendar3"></i>
                            <div>
                                <div class="text-muted">Tanggal Pelaksanaan</div>
                                <div class="fw-semibold text-dark"><?= date('d F Y', strtotime($pelatihan['tanggal'])) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="training-meta-item tabular-nums">
                            <i class="bi bi-clock"></i>
                            <div>
                                <div class="text-muted">Waktu</div>
                                <div class="fw-semibold text-dark"><?= date('H.i', strtotime($pelatihan['jam_mulai'])) ?> – <?= date('H.i', strtotime($pelatihan['jam_selesai'])) ?> WIB</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="training-meta-item tabular-nums">
                            <i class="bi bi-people-fill"></i>
                            <div>
                                <div class="text-muted">Kapasitas Kuota</div>
                                <div class="fw-semibold text-dark"><?= esc($pelatihan['sisa_kuota']) ?> dari <?= esc($pelatihan['kuota']) ?> kursi tersedia</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pendaftaran -->
        <div class="app-card">
            <div class="card-header d-flex align-items-center gap-3">
                <span class="stat-icon-box stat-icon-indigo" style="width: 42px; height: 42px; font-size: 1.15rem;">
                    <i class="bi bi-person-vcard"></i>
                </span>
                <div>
                    <h2 class="h5 fw-bold text-dark mb-0">Formulir Pendaftaran Peserta</h2>
                    <p class="text-muted small mb-0">Isi data diri Anda dengan benar untuk mendapatkan tiket pendaftaran.</p>
                </div>
            </div>

            <div class="card-body p-4">
                <?= $this->include('partials/flash_messages') ?>

                <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                <form action="<?= base_url('daftar/' . $pelatihan['id']) ?>" method="post">
                    <?= csrf_field() ?>

                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text"
                                   class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                   id="nama"
                                   name="nama"
                                   placeholder="Contoh: Eka Hamdan"
                                   value="<?= old('nama') ?>"
                                   required>
                            <?php if (isset($errors['nama'])): ?>
                                <div class="invalid-feedback">
                                    <?= esc($errors['nama']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Alamat Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email"
                                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   id="email"
                                   name="email"
                                   placeholder="Contoh: user@domain.com"
                                   value="<?= old('email') ?>"
                                   required>
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback">
                                    <?= esc($errors['email']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="form-text">Gunakan email aktif. Satu email hanya dapat mendaftar 1 kali pada pelatihan ini.</div>
                    </div>

                    <!-- Nomor HP -->
                    <div class="mb-4">
                        <label for="nomor_hp" class="form-label">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text"
                                   class="form-control <?= isset($errors['nomor_hp']) ? 'is-invalid' : '' ?>"
                                   id="nomor_hp"
                                   name="nomor_hp"
                                   placeholder="Contoh: 08123456789"
                                   value="<?= old('nomor_hp') ?>"
                                   required>
                            <?php if (isset($errors['nomor_hp'])): ?>
                                <div class="invalid-feedback">
                                    <?= esc($errors['nomor_hp']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between gap-2 pt-3 border-top">
                        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send-check me-1"></i> Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
