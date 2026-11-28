<?php
$homeUrl = function_exists('base_url') ? base_url('/') : '/';
$cssUrl  = function_exists('base_url') ? base_url('assets/css/style.css') : '/assets/css/style.css';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terjadi Kesalahan — Pelatihan IT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= esc($cssUrl) ?>" rel="stylesheet">
</head>
<body>
    <main class="error-page-shell">
        <div class="app-card p-4 p-md-5 text-center" style="max-width: 520px; width: 100%;">
            <div class="empty-state-icon mb-3" style="background-color: var(--danger-soft); color: var(--danger);">
                <i class="bi bi-exclamation-octagon"></i>
            </div>
            <div class="error-code-display mb-2">Oops!</div>
            <h1 class="h4 fw-bold text-dark mb-2">Terjadi Gangguan Sistem</h1>
            <p class="text-secondary mb-4">
                Maaf, sistem mengalami kendala tak terduga saat memproses permintaan Anda. Silakan coba beberapa saat lagi.
            </p>
            <div class="d-flex justify-content-center">
                <a href="<?= esc($homeUrl) ?>" class="btn btn-primary px-4">
                    <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>
</body>
</html>

