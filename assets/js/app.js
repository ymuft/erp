/**
 * assets/js/app.js
 * Scripts principais do CRM/ERP
 * ─────────────────────────────────────────
 */

'use strict';

// ── Relógio em tempo real ─────────────────────────────────────
(function clock() {
    const el = document.getElementById('clock-sec');
    const topbarEl = document.getElementById('topbar-time');

    if (!el && !topbarEl) return;

    function pad(n) { return String(n).padStart(2, '0'); }

    function tick() {
        const now = new Date();
        const timeStr = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        const dateStr = now.toLocaleDateString('pt-BR', {
            weekday: 'short', day: '2-digit', month: '2-digit', year: 'numeric'
        });

        if (el) el.textContent = `:${pad(now.getSeconds())}`;
        if (topbarEl) topbarEl.textContent = `${dateStr} • ${timeStr}`;
    }

    tick();
    setInterval(tick, 1000);
})();

// ── Toggle senha (mostrar/ocultar) ───────────────────────────
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = btn.closest('.form-field').querySelector('input');
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';

        // Trocar ícone
        btn.innerHTML = isPassword
            ? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
               </svg>`
            : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
               </svg>`;
    });
});

// ── Fechar alertas automaticamente ───────────────────────────
document.querySelectorAll('.alert').forEach(alert => {
    if (alert.classList.contains('alert-success')) {
        setTimeout(() => {
            alert.style.transition = 'opacity .4s ease, transform .4s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-6px)';
            setTimeout(() => alert.remove(), 400);
        }, 4000);
    }
});

// ── Loading no botão de login ─────────────────────────────────
const loginForm = document.getElementById('login-form');
const loginBtn  = document.getElementById('btn-login');

if (loginForm && loginBtn) {
    loginForm.addEventListener('submit', (e) => {
        // Validação rápida no frontend
        const email = loginForm.querySelector('[name="email"]').value.trim();
        const senha = loginForm.querySelector('[name="senha"]').value.trim();

        if (!email || !senha) {
            e.preventDefault();
            return;
        }

        loginBtn.disabled = true;
        loginBtn.classList.add('loading');
        loginBtn.textContent = 'Verificando...';
    });
}

// ── Sidebar mobile toggle ─────────────────────────────────────
const sidebarToggle = document.getElementById('sidebar-toggle');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebar-overlay');

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        if (overlay) overlay.classList.toggle('active');
    });
}

if (overlay) {
    overlay.addEventListener('click', () => {
        sidebar?.classList.remove('open');
        overlay.classList.remove('active');
    });
}
