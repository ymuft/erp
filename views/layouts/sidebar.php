<?php
/**
 * views/layouts/sidebar.php
 * Menu lateral reutilizável
 */
$user = auth_user();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="sidebar" id="sidebar">

    <!-- Logo -->
    <div class="sidebar-brand">
        <div class="brand-icon">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                <rect width="12" height="12" rx="3" fill="#6366f1"/>
                <rect x="16" width="12" height="12" rx="3" fill="#818cf8" opacity=".7"/>
                <rect y="16" width="12" height="12" rx="3" fill="#818cf8" opacity=".7"/>
                <rect x="16" y="16" width="12" height="12" rx="3" fill="#6366f1" opacity=".5"/>
            </svg>
        </div>
        <div class="brand-text">
            <span class="brand-name"><?= e(APP_NAME) ?></span>
            <span class="brand-version">v<?= APP_VERSION ?></span>
        </div>
    </div>

    <!-- Perfil do usuário -->
    <div class="sidebar-user">
        <div class="user-avatar">
            <?= strtoupper(substr($user['nome'] ?? 'U', 0, 1)) ?>
        </div>
        <div class="user-info">
            <span class="user-name"><?= e($user['nome'] ?? '') ?></span>
            <span class="user-role"><?= e($user['cargo'] ?? '') ?></span>
        </div>
    </div>

    <!-- Navegação -->
    <nav class="sidebar-nav">
        <div class="nav-section-label">Principal</div>

        <a href="<?= APP_URL ?>/views/dashboard/index.php"
           class="nav-item <?= $currentPage === 'index' ? 'active' : '' ?>">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- Placeholders para próximas etapas -->
        <a href="#" class="nav-item disabled" title="Em breve">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span>Clientes</span>
            <span class="nav-badge">Em breve</span>
        </a>

        <a href="#" class="nav-item disabled" title="Em breve">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
            <span>Pedidos</span>
            <span class="nav-badge">Em breve</span>
        </a>

        <a href="#" class="nav-item disabled" title="Em breve">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"/>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
            <span>Financeiro</span>
            <span class="nav-badge">Em breve</span>
        </a>

        <a href="#" class="nav-item disabled" title="Em breve">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="20" x2="18" y2="10"/>
                <line x1="12" y1="20" x2="12" y2="4"/>
                <line x1="6"  y1="20" x2="6"  y2="14"/>
            </svg>
            <span>Relatórios</span>
            <span class="nav-badge">Em breve</span>
        </a>

        <div class="nav-divider"></div>
        <div class="nav-section-label">Sistema</div>

        <a href="<?= APP_URL ?>/logout" class="nav-item nav-logout">
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            <span>Sair</span>
        </a>
    </nav>

    <!-- Rodapé sidebar -->
    <div class="sidebar-footer">
        <span><?= date('d/m/Y') ?></span>
        <span><?= date('H:i') ?> <span id="clock-sec"></span></span>
    </div>

</aside>
