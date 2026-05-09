<?php
/**
 * views/auth/login.php
 * Tela de login moderna e segura
 */

// Bootstrap (se acessada diretamente, sem o router)
if (!defined('APP_NAME')) {
    require_once dirname(__DIR__, 2) . '/routes/routes.php';
    exit;
}

// Redireciona se já estiver logado
if (auth_check()) {
    redirect('/views/dashboard/index.php');
}

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= e(APP_NAME) ?></title>

    <!-- Favicon SVG inline -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 28 28'><rect width='12' height='12' rx='3' fill='%236366f1'/><rect x='16' width='12' height='12' rx='3' fill='%23818cf8' opacity='.7'/><rect y='16' width='12' height='12' rx='3' fill='%23818cf8' opacity='.7'/><rect x='16' y='16' width='12' height='12' rx='3' fill='%236366f1' opacity='.5'/></svg>">

    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">

    <style>
        /* Estilos específicos desta página */
        body { background: #0f1117; }
    </style>
</head>
<body>

<div class="login-page">
    <!-- Orbs decorativos -->
    <div class="login-orb login-orb-1"></div>
    <div class="login-orb login-orb-2"></div>

    <!-- ── Painel esquerdo (decorativo, desktop only) ──────── -->
    <div class="login-panel-left">

        <div class="login-panel-brand">
            <div class="login-panel-brand-icon">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                    <rect width="12" height="12" rx="3" fill="#6366f1"/>
                    <rect x="16" width="12" height="12" rx="3" fill="#818cf8" opacity=".7"/>
                    <rect y="16" width="12" height="12" rx="3" fill="#818cf8" opacity=".7"/>
                    <rect x="16" y="16" width="12" height="12" rx="3" fill="#6366f1" opacity=".5"/>
                </svg>
            </div>
            <div>
                <div class="login-panel-brand-text"><?= e(APP_NAME) ?></div>
                <div class="login-panel-brand-sub">v<?= APP_VERSION ?> · Sistema Integrado</div>
            </div>
        </div>

        <ul class="login-feature-list">
            <li class="login-feature">
                <div class="login-feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div>
                    <strong style="color:#fff;display:block;font-size:14px;margin-bottom:2px">Gestão de Clientes</strong>
                    Cadastro completo com histórico e segmentação avançada
                </div>
            </li>
            <li class="login-feature">
                <div class="login-feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>
                <div>
                    <strong style="color:#fff;display:block;font-size:14px;margin-bottom:2px">Controle Financeiro</strong>
                    Fluxo de caixa, contas a pagar e receber em tempo real
                </div>
            </li>
            <li class="login-feature">
                <div class="login-feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="20" x2="18" y2="10"/>
                        <line x1="12" y1="20" x2="12" y2="4"/>
                        <line x1="6"  y1="20" x2="6"  y2="14"/>
                    </svg>
                </div>
                <div>
                    <strong style="color:#fff;display:block;font-size:14px;margin-bottom:2px">Relatórios & Analytics</strong>
                    Dashboards inteligentes com KPIs estratégicos
                </div>
            </li>
            <li class="login-feature">
                <div class="login-feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <div>
                    <strong style="color:#fff;display:block;font-size:14px;margin-bottom:2px">Segurança Enterprise</strong>
                    Autenticação segura com sessões protegidas e logs de auditoria
                </div>
            </li>
        </ul>
    </div>

    <!-- ── Painel direito (formulário) ───────────────────────── -->
    <div class="login-panel-right">
        <div class="login-box">

            <!-- Logo mobile -->
            <div class="login-logo-mobile">
                <svg width="32" height="32" viewBox="0 0 28 28" fill="none">
                    <rect width="12" height="12" rx="3" fill="#6366f1"/>
                    <rect x="16" width="12" height="12" rx="3" fill="#818cf8" opacity=".7"/>
                    <rect y="16" width="12" height="12" rx="3" fill="#818cf8" opacity=".7"/>
                    <rect x="16" y="16" width="12" height="12" rx="3" fill="#6366f1" opacity=".5"/>
                </svg>
                <span style="font-size:18px;font-weight:800;color:#fff;letter-spacing:-.3px"><?= e(APP_NAME) ?></span>
            </div>

            <div class="login-box-header">
                <h1 class="login-box-title">Bem-vindo de volta</h1>
                <p class="login-box-sub">Faça login para acessar o sistema</p>
            </div>

            <!-- Flash messages -->
            <?php require VIEWS_PATH . '/layouts/flash.php'; ?>

            <!-- Formulário -->
            <form
                id="login-form"
                action="<?= APP_URL ?>/auth/login"
                method="POST"
                novalidate
            >
                <!-- Token CSRF -->
                <?= csrf_field() ?>

                <!-- E-mail -->
                <div class="form-group">
                    <label class="form-label" for="email">E-mail</label>
                    <div class="form-field">
                        <span class="form-field-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="seu@email.com"
                            value="<?= e($_POST['email'] ?? '') ?>"
                            autocomplete="email"
                            required
                        >
                    </div>
                </div>

                <!-- Senha -->
                <div class="form-group">
                    <label class="form-label" for="senha">Senha</label>
                    <div class="form-field">
                        <span class="form-field-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="senha"
                            name="senha"
                            class="form-input"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                            minlength="6"
                        >
                        <button type="button" class="toggle-password" aria-label="Mostrar senha">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Botão entrar -->
                <button
                    type="submit"
                    id="btn-login"
                    class="btn-login"
                >
                    Entrar no Sistema
                </button>
            </form>

            <!-- Credenciais padrão (remova em produção) -->
            <?php if (APP_DEBUG): ?>
            <div class="demo-credentials">
                <div>🔐 Credenciais padrão (desenvolvimento)</div>
                <div><strong>admin@sistema.com</strong></div>
                <div>Senha: <strong>Admin@123</strong></div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>
