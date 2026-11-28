/**
 * Sistem Pendaftaran Pelatihan IT — Front-end Interactions
 */
document.addEventListener('DOMContentLoaded', function () {
    initPasswordToggles();
    initAdminSidebar();
    initConfirmModal();
});

/**
 * Toggle visibility of password inputs (e.g. login page).
 */
function initPasswordToggles() {
    var toggles = document.querySelectorAll('[data-toggle-password]');
    toggles.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-toggle-password');
            var input = document.getElementById(targetId);
            if (!input) {
                return;
            }

            var isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            btn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            btn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');

            var icon = btn.querySelector('i');
            if (icon) {
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });
}

/**
 * Responsive sidebar collapse/drawer for admin tablet & mobile screens.
 */
function initAdminSidebar() {
    var sidebar = document.getElementById('adminSidebar');
    var toggleBtn = document.getElementById('sidebarToggle');
    var closeBtn = document.getElementById('sidebarClose');
    var backdrop = document.getElementById('adminBackdrop');

    if (!sidebar) {
        return;
    }

    function openSidebar() {
        sidebar.classList.add('show');
        if (backdrop) {
            backdrop.classList.add('show');
        }
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-expanded', 'true');
        }
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        if (backdrop) {
            backdrop.classList.remove('show');
        }
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && sidebar.classList.contains('show')) {
            closeSidebar();
        }
    });
}

/**
 * Bootstrap 5 confirmation modal for destructive POST forms (delete/cancel).
 * Preserves original form action, method, and CSRF hidden token.
 */
function initConfirmModal() {
    var modalEl = document.getElementById('confirmActionModal');
    if (!modalEl || typeof bootstrap === 'undefined') {
        return;
    }

    var modal = new bootstrap.Modal(modalEl);
    var titleEl = document.getElementById('confirmModalTitle');
    var messageEl = document.getElementById('confirmModalMessage');
    var iconEl = document.getElementById('confirmModalIcon');
    var confirmBtn = document.getElementById('confirmModalSubmit');
    var pendingForm = null;

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form || !form.classList || !form.classList.contains('js-confirm-form')) {
            return;
        }

        if (form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();
        pendingForm = form;

        var title = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
        var message = form.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        var btnText = form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
        var variant = form.getAttribute('data-confirm-variant') || 'danger';

        if (titleEl) {
            titleEl.textContent = title;
        }
        if (messageEl) {
            messageEl.textContent = message;
        }
        if (confirmBtn) {
            confirmBtn.textContent = btnText;
            confirmBtn.className = 'btn px-4 ' + (variant === 'warning' ? 'btn-warning text-dark' : 'btn-danger');
        }
        if (iconEl) {
            iconEl.className = 'bi ' + (variant === 'warning' ? 'bi-exclamation-circle text-warning' : 'bi-trash3 text-danger');
        }

        modal.show();
    });

    if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
            if (!pendingForm) {
                return;
            }
            var formToSubmit = pendingForm;
            pendingForm = null;
            formToSubmit.dataset.confirmed = 'true';
            modal.hide();
            formToSubmit.submit();
        });
    }

    modalEl.addEventListener('hidden.bs.modal', function () {
        pendingForm = null;
    });
}
