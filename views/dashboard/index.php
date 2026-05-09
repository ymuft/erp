<?php
/**
 * views/dashboard/index.php
 * Dashboard principal — PROTEGIDO (requer login)
 */

// Bootstrap se acessada diretamente
if (!defined('APP_NAME')) {
    require_once dirname(__DIR__, 2) . '/routes/routes.php';
    exit;
}

// Middleware de autenticação
auth_require('/views/auth/login.php');

$user  = auth_user();
$flash = flash_get();
$now   = new DateTime('now', new DateTimeZone(APP_TIMEZONE));

// Saudação dinâmica
$hora = (int)$now->format('H');
$saudacao = match(true) {
    $hora >= 5  && $hora < 12 => 'Bom dia',
    $hora >= 12 && $hora < 18 => 'Boa tarde',
    default                   => 'Boa noite',
};
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — <?= e(APP_NAME) ?></title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 28 28'><rect width='12' height='12' rx='3' fill='%236366f1'/><rect x='16' width='12' height='12' rx='3' fill='%23818cf8' opacity='.7'/><rect y='16' width='12' height='12' rx='3' fill='%23818cf8' opacity='.7'/><rect x='16' y='16' width='12' height='12' rx='3' fill='%236366f1' opacity='.5'/></svg>">

    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<div class="app-layout">

    <!-- Overlay mobile -->
    <div id="sidebar-overlay" style="
        display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:99;
        " onclick="this.style.display='none';document.getElementById('sidebar').classList.remove('open')">
    </div>

    <!-- ── Sidebar ────────────────────────────────────────── -->
    <?php require VIEWS_PATH . '/layouts/sidebar.php'; ?>

    <!-- ── Conteúdo principal ─────────────────────────────── -->
    <div class="app-content">

        <!-- Topbar -->
        <header class="topbar">
            <!-- Toggle mobile -->
            <button
                id="sidebar-toggle"
                style="display:none;background:none;border:none;cursor:pointer;color:#6b7280;padding:6px"
                aria-label="Menu"
            >
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6"  x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>

            <span class="topbar-title">Dashboard</span>

            <div class="topbar-right">
                <span class="topbar-time" id="topbar-time">
                    <?= $now->format('d/m/Y • H:i:s') ?>
                </span>

                <a href="<?= APP_URL ?>/logout" class="topbar-logout">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Sair
                </a>
            </div>
        </header>

        <!-- Conteúdo da página -->
        <main class="page-content">

            <!-- Flash messages -->
            <?php require VIEWS_PATH . '/layouts/flash.php'; ?>

            <!-- Card boas-vindas -->
            <div class="card welcome-card">
                <div class="welcome-title">
                    <?= e($saudacao) ?>, <?= e($user['nome']) ?>! 👋
                </div>
                <div class="welcome-sub">
                    Você está acessando o <?= e(APP_NAME) ?>. Tudo certo por aqui.
                </div>
                <div class="welcome-meta">
                    <span>
                        <strong><?= e($user['cargo']) ?></strong>
                    </span>
                    <span>·</span>
                    <span>
                        <strong><?= $now->format('l, d \d\e F \d\e Y') ?></strong>
                    </span>
                    <span>·</span>
                    <span id="topbar-time-welcome">
                        <?= $now->format('H:i') ?>
                    </span>
                </div>
            </div>

            <!-- Cards de métricas (placeholders) -->
            <div class="cards-grid">
                <div class="card">
                    <div class="card-icon indigo">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="card-label">Clientes</div>
                    <div class="card-value">—</div>
                    <div class="card-sub">Módulo em breve</div>
                </div>

                <div class="card">
                    <div class="card-icon emerald">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </div>
                    <div class="card-label">Pedidos</div>
                    <div class="card-value">—</div>
                    <div class="card-sub">Módulo em breve</div>
                </div>

                <div class="card">
                    <div class="card-icon amber">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <div class="card-label">Receita</div>
                    <div class="card-value">—</div>
                    <div class="card-sub">Módulo em breve</div>
                </div>

                <div class="card">
                    <div class="card-icon rose">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="20" x2="18" y2="10"/>
                            <line x1="12" y1="20" x2="12" y2="4"/>
                            <line x1="6"  y1="20" x2="6"  y2="14"/>
                        </svg>
                    </div>
                    <div class="card-label">Relatórios</div>
                    <div class="card-value">—</div>
                    <div class="card-sub">Módulo em breve</div>
                </div>
            </div>

            <!-- Informações do sistema -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;flex-wrap:wrap">

                <!-- Sessão atual -->
                <div class="system-card">
                    <div class="system-card-title">
                        🔐 Sessão Atual
                    </div>

                    <div class="system-item">
                        <span class="system-item-label">Usuário</span>
                        <span class="system-item-value"><?= e($user['nome']) ?></span>
                    </div>
                    <div class="system-item">
                        <span class="system-item-label">E-mail</span>
                        <span class="system-item-value"><?= e($user['email']) ?></span>
                    </div>
                    <div class="system-item">
                        <span class="system-item-label">Cargo</span>
                        <span class="system-item-value"><?= e($user['cargo']) ?></span>
                    </div>
                    <div class="system-item">
                        <span class="system-item-label">ID da Sessão</span>
                        <span class="system-item-value"><?= substr(session_id(), 0, 16) ?>…</span>
                    </div>
                    <div class="system-item">
                        <span class="system-item-label">Status</span>
                        <span class="badge badge-success">Autenticado</span>
                    </div>
                </div>

                <!-- Info do sistema -->
                <div class="system-card">
                    <div class="system-card-title">
                        ⚙️ Informações do Sistema
                    </div>

                    <div class="system-item">
                        <span class="system-item-label">Versão</span>
                        <span class="system-item-value"><?= APP_VERSION ?></span>
                    </div>
                    <div class="system-item">
                        <span class="system-item-label">PHP</span>
                        <span class="system-item-value"><?= PHP_VERSION ?></span>
                    </div>
                    <div class="system-item">
                        <span class="system-item-label">Ambiente</span>
                        <span class="badge <?= APP_ENV === 'production' ? 'badge-success' : 'badge-warning' ?>">
                            <?= ucfirst(APP_ENV) ?>
                        </span>
                    </div>
                    <div class="system-item">
                        <span class="system-item-label">Fuso Horário</span>
                        <span class="system-item-value"><?= APP_TIMEZONE ?></span>
                    </div>
                    <div class="system-item">
                        <span class="system-item-label">Banco de Dados</span>
                        <span class="badge badge-success">Conectado</span>
                    </div>
                </div>

            </div>

            <!-- Próximas etapas -->
            <div class="system-card" style="margin-top:20px">
                <div class="system-card-title">🚀 Próximas Etapas do Sistema</div>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;padding-top:4px">
                    <?php
                    $etapas = [
                        ['Etapa 2', 'Módulo de Clientes', 'Cadastro, listagem e CRUD completo', 'indigo'],
                        ['Etapa 3', 'Módulo de Pedidos', 'Criação e gestão de pedidos', 'emerald'],
                        ['Etapa 4', 'Módulo Financeiro', 'Contas, fluxo de caixa e boletos', 'amber'],
                        ['Etapa 5', 'Relatórios', 'Dashboards com gráficos e KPIs', 'rose'],
                        ['Etapa 6', 'API REST', 'Endpoints para integrações externas', 'sky'],
                    ];
                    foreach ($etapas as $e_):
                    ?>
                    <div style="padding:14px;background:var(--bg-main);border-radius:var(--radius-sm);border:1px solid var(--border)">
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--accent);margin-bottom:4px">
                            <?= e($e_[0]) ?>
                        </div>
                        <div style="font-size:13px;font-weight:600;color:var(--text-primary);margin-bottom:4px">
                            <?= e($e_[1]) ?>
                        </div>
                        <div style="font-size:12px;color:var(--text-muted)">
                            <?= e($e_[2]) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </main>
    </div><!-- /.app-content -->
</div><!-- /.app-layout -->

<script src="<?= APP_URL ?>/assets/js/app.js"></script>

<style>
    /* Ativa o toggle no mobile */
    @media (max-width: 768px) {
        #sidebar-toggle { display: block !important; }
        #sidebar-overlay { display: block !important; }
    }
</style>

</body>
</html>
