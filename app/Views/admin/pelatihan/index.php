<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Kelola Pelatihan</h1>
        <p class="text-secondary mb-0">Daftar seluruh pelatihan, jadwal pelaksanaan, dan kapasitas kuota peserta.</p>
    </div>
    <a href="<?= base_url('/admin/pelatihan/tambah') ?>" class="btn btn-primary px-3 py-2">
        <i class="bi bi-plus-circle me-1"></i> Tambah Pelatihan
    </a>
</div>

<?= $this->include('partials/flash_messages') ?>

<div class="app-card app-table-wrapper">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-journal-code text-primary fs-5"></i>
            <h2 class="h6 fw-bold mb-0">Daftar Pelatihan &amp; Jadwal</h2>
        </div>
        <span class="status-pill status-pill-info tabular-nums">
            Total: <?= count($pelatihan ?? []) ?> Pelatihan
        </span>
    </div>

    <div class="table-responsive">
        <table class="table app-table align-middle">
            <thead>
                <tr>
                    <th class="ps-4" style="width: 56px;">No</th>
                    <th>Judul Pelatihan</th>
                    <th>Instruktur</th>
                    <th>Tanggal &amp; Waktu</th>
                    <th class="text-center">Sisa / Kuota</th>
                    <th class="text-center">Status</th>
                    <th class="text-end pe-4" style="width: 240px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pelatihan)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="bi bi-journal-x"></i>
                                </div>
                                <h3 class="h6 fw-bold text-dark mb-1">Belum Ada Data Pelatihan</h3>
                                <p class="text-muted small mb-3">
                                    Tambahkan pelatihan IT pertama Anda untuk mulai membuka pendaftaran peserta.
                                </p>
                                <a href="<?= base_url('/admin/pelatihan/tambah') ?>" class="btn btn-primary btn-sm px-3">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Pelatihan
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($pelatihan as $item): ?>
                        <?php
                            $isTersedia = ($item['status'] === 'Tersedia' && (int) $item['sisa_kuota'] > 0);
                            $kuotaTotal = max(1, (int) $item['kuota']);
                            $terisi     = max(0, $kuotaTotal - (int) $item['sisa_kuota']);
                            $persen     = min(100, (int) round(($terisi / $kuotaTotal) * 100));
                        ?>
                        <tr>
                            <td class="ps-4 fw-semibold text-muted tabular-nums"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= esc($item['judul']) ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 text-secondary">
                                    <i class="bi bi-person-badge text-primary"></i>
                                    <span><?= esc($item['instruktur']) ?></span>
                                </div>
                            </td>
                            <td class="tabular-nums">
                                <div class="fw-medium text-dark">
                                    <i class="bi bi-calendar3 me-1 text-primary"></i>
                                    <?= date('d M Y', strtotime($item['tanggal'])) ?>
                                </div>
                                <div class="small text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    <?= date('H.i', strtotime($item['jam_mulai'])) ?> – <?= date('H.i', strtotime($item['jam_selesai'])) ?> WIB
                                </div>
                            </td>
                            <td class="text-center tabular-nums">
                                <div>
                                    <span class="fw-bold <?= $isTersedia ? 'text-success' : 'text-danger' ?>">
                                        <?= esc($item['sisa_kuota']) ?>
                                    </span>
                                    <span class="text-muted">/ <?= esc($item['kuota']) ?></span>
                                </div>
                                <div class="quota-bar" title="<?= esc($terisi) ?> dari <?= esc($item['kuota']) ?> terisi">
                                    <div class="quota-bar-fill <?= $isTersedia ? '' : 'is-full' ?>" style="width: <?= $persen ?>%;"></div>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($isTersedia): ?>
                                    <span class="status-pill status-pill-success">Tersedia</span>
                                <?php else: ?>
                                    <span class="status-pill status-pill-danger">Penuh</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-1 justify-content-end">
                                    <a href="<?= base_url('/admin/peserta/' . $item['id']) ?>"
                                       class="btn btn-sm btn-outline-primary btn-action-icon"
                                       title="Lihat Peserta">
                                        <i class="bi bi-people-fill"></i>
                                        <span>Peserta</span>
                                    </a>
                                    <a href="<?= base_url('/admin/pelatihan/ubah/' . $item['id']) ?>"
                                       class="btn btn-sm btn-outline-secondary btn-action-icon"
                                       title="Ubah Pelatihan">
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Ubah</span>
                                    </a>
                                    <form action="<?= base_url('/admin/pelatihan/hapus/' . $item['id']) ?>"
                                          method="post"
                                          class="d-inline js-confirm-form"
                                          data-confirm-title="Hapus Pelatihan?"
                                          data-confirm-message="Menghapus pelatihan &quot;<?= esc($item['judul']) ?>&quot; akan otomatis menghapus seluruh riwayat pendaftaran peserta di dalamnya. Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-btn="Ya, Hapus Pelatihan"
                                          data-confirm-variant="danger">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger btn-action-icon"
                                                title="Hapus Pelatihan"
                                                aria-label="Hapus <?= esc($item['judul']) ?>">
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
