<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-3">
    <a href="<?= base_url('/admin/pelatihan') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelola Pelatihan
    </a>
</div>

<!-- Header Informasi Pelatihan -->
<div class="app-card mb-4">
    <div class="training-card-top-bar <?= ($pelatihan['status'] === 'Tersedia' && (int) $pelatihan['sisa_kuota'] > 0) ? '' : 'is-full' ?>"></div>
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="text-muted small fw-semibold text-uppercase mb-1">Detail Pelatihan</div>
                <h1 class="h4 fw-bold text-primary mb-2"><?= esc($pelatihan['judul']) ?></h1>
                <div class="d-flex flex-wrap gap-3 text-secondary small">
                    <span><i class="bi bi-person-badge text-primary me-1"></i>Instruktur: <strong class="text-dark"><?= esc($pelatihan['instruktur']) ?></strong></span>
                    <span class="tabular-nums"><i class="bi bi-calendar3 text-primary me-1"></i><?= date('d F Y', strtotime($pelatihan['tanggal'])) ?></span>
                    <span class="tabular-nums"><i class="bi bi-clock text-primary me-1"></i><?= date('H.i', strtotime($pelatihan['jam_mulai'])) ?> – <?= date('H.i', strtotime($pelatihan['jam_selesai'])) ?> WIB</span>
                </div>
            </div>

            <div class="text-md-end">
                <div class="text-muted small mb-1">Status &amp; Sisa Kuota</div>
                <div class="d-flex align-items-center justify-content-md-end gap-2">
                    <?php if ($pelatihan['status'] === 'Tersedia' && (int) $pelatihan['sisa_kuota'] > 0): ?>
                        <span class="status-pill status-pill-success">Tersedia</span>
                    <?php else: ?>
                        <span class="status-pill status-pill-danger">Penuh</span>
                    <?php endif; ?>
                    <span class="fs-5 fw-bold text-dark tabular-nums">
                        <?= esc($pelatihan['sisa_kuota']) ?> <span class="text-muted fs-6 fw-normal">/ <?= esc($pelatihan['kuota']) ?> tempat</span>
                    </span>
                </div>
            </div>
        </div>

        <hr class="my-3">

        <div class="d-flex flex-wrap gap-2">
            <span class="status-pill status-pill-success tabular-nums">
                Aktif Terdaftar: <?= esc($total_terdaftar) ?>
            </span>
            <span class="status-pill status-pill-secondary tabular-nums">
                Dibatalkan: <?= esc($total_dibatalkan) ?>
            </span>
        </div>
    </div>
</div>

<?= $this->include('partials/flash_messages') ?>

<!-- Tabel Daftar Peserta -->
<div class="app-card app-table-wrapper">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-people-fill text-primary fs-5"></i>
            <h2 class="h6 fw-bold mb-0">Daftar Peserta Pelatihan</h2>
        </div>
        <span class="status-pill status-pill-info tabular-nums">
            Total Riwayat: <?= count($peserta ?? []) ?>
        </span>
    </div>

    <div class="table-responsive">
        <table class="table app-table align-middle">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 56px;">No</th>
                    <th>No. Tiket</th>
                    <th>Nama Peserta</th>
                    <th>Email</th>
                    <th>Nomor HP</th>
                    <th>Waktu Mendaftar</th>
                    <th class="text-center">Status</th>
                    <th class="text-end pe-4" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($peserta)): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="bi bi-person-x"></i>
                                </div>
                                <h3 class="h6 fw-bold text-dark mb-1">Belum Ada Peserta Terdaftar</h3>
                                <p class="text-muted small mb-0">
                                    Belum ada peserta yang mendaftar pada pelatihan ini.
                                </p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($peserta as $p): ?>
                        <tr>
                            <td class="ps-4 fw-semibold text-muted tabular-nums"><?= $no++ ?></td>
                            <td>
                                <span class="badge bg-light text-dark border tabular-nums px-2 py-1">
                                    #<?= sprintf('%05d', $p['id']) ?>
                                </span>
                            </td>
                            <td class="fw-bold text-dark"><?= esc($p['nama']) ?></td>
                            <td class="text-secondary"><?= esc($p['email']) ?></td>
                            <td class="tabular-nums text-secondary"><?= esc($p['nomor_hp']) ?></td>
                            <td class="small text-muted tabular-nums">
                                <?= date('d/m/Y H:i', strtotime($p['created_at'])) ?>
                            </td>
                            <td class="text-center">
                                <?php if ($p['status'] === 'Terdaftar'): ?>
                                    <span class="status-pill status-pill-success">Terdaftar</span>
                                <?php else: ?>
                                    <span class="status-pill status-pill-secondary">Dibatalkan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1 justify-content-end">
                                    <?php if ($p['status'] === 'Terdaftar'): ?>
                                        <form action="<?= base_url('/admin/peserta/batalkan/' . $p['id']) ?>"
                                              method="post"
                                              class="d-inline js-confirm-form"
                                              data-confirm-title="Batalkan Pendaftaran?"
                                              data-confirm-message="Apakah Anda yakin ingin membatalkan pendaftaran peserta <?= esc($p['nama']) ?>? Sisa kuota pelatihan akan otomatis bertambah 1."
                                              data-confirm-btn="Ya, Batalkan"
                                              data-confirm-variant="warning">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-warning text-dark btn-action-icon"
                                                    title="Batalkan Pendaftaran">
                                                <i class="bi bi-x-circle"></i>
                                                <span>Batalkan</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form action="<?= base_url('/admin/peserta/hapus/' . $p['id']) ?>"
                                          method="post"
                                          class="d-inline js-confirm-form"
                                          data-confirm-title="Hapus Data Peserta?"
                                          data-confirm-message="Apakah Anda yakin ingin menghapus riwayat pendaftaran <?= esc($p['nama']) ?> secara permanen?"
                                          data-confirm-btn="Ya, Hapus Permanen"
                                          data-confirm-variant="danger">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger btn-action-icon"
                                                title="Hapus Data Peserta"
                                                aria-label="Hapus <?= esc($p['nama']) ?>">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
