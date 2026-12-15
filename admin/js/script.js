/**
 * ============================================================
 *  Shri Kamachi Admin Panel — Global scripts
 * ============================================================
 */
(function () {
    'use strict';

    /* ---------------- Sidebar toggle ---------------- */
    const body = document.body;

    function setSidebarCollapsed(collapsed) {
        body.classList.toggle('sidebar-collapsed', collapsed);
        try { localStorage.setItem('sk_sidebar', collapsed ? '1' : '0'); } catch (e) {}
    }

    function setSidebarMobile(open) {
        body.classList.toggle('sidebar-mobile-open', open);
    }

    document.querySelectorAll('[data-sidebar-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                setSidebarMobile(!body.classList.contains('sidebar-mobile-open'));
            } else {
                setSidebarCollapsed(!body.classList.contains('sidebar-collapsed'));
            }
        });
    });

    document.querySelectorAll('[data-sidebar-close]').forEach(function (el) {
        el.addEventListener('click', function () { setSidebarMobile(false); });
    });

    // Restore collapsed state
    try {
        if (localStorage.getItem('sk_sidebar') === '1' && window.innerWidth >= 992) {
            body.classList.add('sidebar-collapsed');
        }
    } catch (e) {}

    // Close mobile sidebar when resizing to desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) setSidebarMobile(false);
    });

    /* ---------------- Sidebar group (Bookings) ---------------- */
    document.querySelectorAll('.sidebar-group-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.closest('.sidebar-group').classList.toggle('open');
        });
    });

    /* ---------------- Clock / date ---------------- */
    function pad(n) { return (n < 10 ? '0' : '') + n; }

    const timeEl   = document.getElementById('navTime');
    const dateEl   = document.getElementById('navDate');
    const headerDateEl = document.getElementById('headerDate');

    function tick() {
        const now = new Date();
        const time = now.getHours() + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
        const date = now.toLocaleDateString('en-IN', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });

        if (timeEl) timeEl.textContent = time;
        if (dateEl) dateEl.textContent = date;
        if (headerDateEl) headerDateEl.textContent = date;
    }
    tick();
    setInterval(tick, 1000);

    /* ---------------- Global search ---------------- */
    const searchInput = document.querySelector('#globalSearch input');
    if (searchInput) {
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && searchInput.value.trim()) {
                window.location.href = document.querySelector('body').dataset.adminBase
                    ? document.querySelector('body').dataset.adminBase + 'bookings/index.php?q=' + encodeURIComponent(searchInput.value.trim())
                    : 'bookings/index.php?q=' + encodeURIComponent(searchInput.value.trim());
            }
        });
    }

    /* ---------------- Toast helper ---------------- */
    window.showToast = function (message, type) {
        type = type || 'success';
        const icons = { success: 'fa-circle-check', error: 'fa-circle-xmark', warning: 'fa-triangle-exclamation', info: 'fa-circle-info' };
        const colors = { success: '#10B981', error: '#EF4444', warning: '#F59E0B', info: '#3B82F6' };
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: type,
            iconHtml: '<i class="fa-solid ' + (icons[type] || icons.info) + '"></i>',
            title: message,
            showConfirmButton: false,
            timer: 2600,
            timerProgressBar: true,
            customClass: { popup: 'sk-toast', icon: 'sk-toast-icon' }
        });
    };

    /* ---------------- Delete booking (SweetAlert confirm) ---------------- */
    document.querySelectorAll('[data-delete-booking]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const id = btn.getAttribute('data-delete-booking');
            const name = btn.getAttribute('data-name') || 'this booking';

            Swal.fire({
                title: 'Delete booking?',
                html: 'Booking <b>#' + id + '</b> — ' + escapeHtml(name) + ' will be permanently deleted.<br>This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fa-solid fa-trash-can me-1"></i> Yes, delete it',
                cancelButtonText: '<i class="fa-solid fa-xmark me-1"></i> Cancel',
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#64748B',
                reverseButtons: true,
                customClass: { popup: 'rounded-4' }
            }).then(function (result) {
                if (!result.isConfirmed) return;

                // Token for CSRF — read from the page
                const token = getCsrfToken();

                fetch('delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-Token': token },
                    body: 'id=' + encodeURIComponent(id) + '&ajax=1&_token=' + encodeURIComponent(token)
                })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.ok) {
                            showToast(data.message, 'success');
                            const row = btn.closest('tr');
                            if (row) {
                                row.style.transition = 'opacity .3s'; row.style.opacity = '0';
                                setTimeout(function () { row.remove(); }, 280);
                            } else {
                                setTimeout(function () { window.location.href = 'index.php'; }, 900);
                            }
                        } else {
                            showToast(data.message || 'Could not delete booking.', 'error');
                        }
                    })
                    .catch(function () { showToast('Network error. Please try again.', 'error'); });
            });
        });
    });

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = String(str);
        return div.innerHTML;
    }

    /* ---------------- View booking modal ---------------- */
    document.querySelectorAll('[data-view-booking]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const id = btn.getAttribute('data-view-booking');
            const modalEl = document.getElementById('viewBookingModal');
            const bodyEl = document.getElementById('viewBookingBody');
            if (!modalEl || !bodyEl) return;

            bodyEl.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-teal" role="status"></div></div>';

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();

            fetch('view.php?id=' + encodeURIComponent(id) + '&modal=1', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.text(); })
                .then(function (html) { bodyEl.innerHTML = html; })
                .catch(function () {
                    bodyEl.innerHTML = '<div class="text-center py-5 text-muted"><i class="fa-regular fa-circle-xmark fa-3x mb-3"></i><p>Could not load booking details.</p></div>';
                });
        });
    });

    /* ---------------- Password toggle (admin pages) ---------------- */
    document.querySelectorAll('.password-toggle[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.querySelector(btn.getAttribute('data-toggle-password'));
            if (!target) return;
            const icon = btn.querySelector('i');
            const show = target.type === 'password';
            target.type = show ? 'text' : 'password';
            icon.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    });

    /* ---------------- Count-up animation ---------------- */
    function animateCount(el) {
        const target = parseFloat(el.getAttribute('data-count') || '0');
        const dur = 900;
        const start = performance.now();
        function step(now) {
            const p = Math.min(1, (now - start) / dur);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased).toLocaleString('en-IN');
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    const io = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                animateCount(entry.target);
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.4 }) : null;

    document.querySelectorAll('.count-up[data-count]').forEach(function (el) {
        if (io) io.observe(el); else animateCount(el);
    });

    /* ---------------- Flash message toast ---------------- */
    document.addEventListener('DOMContentLoaded', function () {
        const flash = document.body.getAttribute('data-flash');
        if (flash) showToast(flash, 'success');
        const flashErr = document.body.getAttribute('data-flash-error');
        if (flashErr) showToast(flashErr, 'error');
    });

    /* ---------------- Service-type conditional fields (edit page) ---------------- */
    const serviceSelect = document.getElementById('serviceType');
    if (serviceSelect) {
        const taxiFields = document.querySelectorAll('.taxi-fields');
        const caterFields = document.querySelectorAll('.catering-fields');

        function applyService() {
            const isTaxi = serviceSelect.value === 'taxi';
            taxiFields.forEach(function (el) { el.style.display = isTaxi ? '' : 'none'; });
            caterFields.forEach(function (el) { el.style.display = isTaxi ? 'none' : ''; });
        }
        applyService();
        serviceSelect.addEventListener('change', applyService);
    }

    /* ---------------- Settings preview (company tab) ---------------- */
    function bindLivePreview() {
        const map = {
            company_name: 'pvName',
            company_tagline: 'pvTagline',
            phone_catering: 'pvCat',
            phone_taxi: 'pvTaxi',
            email: 'pvMail',
            bank_name: 'pvBank',
            upi: 'pvUpi'
        };
        Object.keys(map).forEach(function (name) {
            const input = document.querySelector('input[name="' + name + '"]');
            const target = document.getElementById(map[name]);
            if (input && target) {
                input.addEventListener('input', function () { target.textContent = input.value || '—'; });
            }
        });
    }
    bindLivePreview();

    /* ---------------- Password strength meter ---------------- */
    const pwInput = document.querySelector('input[name="new_password"]');
    if (pwInput) {
        const bar = document.getElementById('pwBar');
        const txt = document.getElementById('pwText');
        pwInput.addEventListener('input', function () {
            const v = pwInput.value;
            let score = 0;
            if (v.length >= 8) score++;
            if (v.length >= 12) score++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
            if (/[0-9]/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;

            if (!v) { bar.style.width = '0'; bar.className = 'password-strength-bar'; txt.textContent = ''; return; }

            if (score <= 1) { bar.className = 'password-strength-bar weak'; txt.textContent = 'Weak password'; }
            else if (score <= 3) { bar.className = 'password-strength-bar medium'; txt.textContent = 'Medium password'; }
            else { bar.className = 'password-strength-bar strong'; txt.textContent = 'Strong password'; }
            bar.style.width = Math.min(100, 15 + score * 17) + '%';
        });
    }
})();
