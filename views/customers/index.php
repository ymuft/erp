<?php
if (!defined('APP_NAME')) { require_once dirname(__DIR__, 2) . '/routes/routes.php'; exit; }
auth_require();
$user = auth_user();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php require VIEWS_PATH . '/layouts/sidebar.php'; ?>

    <div class="app-content">
        <header class="topbar">
            <span class="topbar-title">Gestão de Clientes</span>
            <div class="topbar-right">
                <a href="<?= APP_URL ?>/customers/create" class="btn btn-indigo" style="text-decoration:none; padding:8px 16px; border-radius:6px; font-size:13px; background:var(--accent); color:white;">
                    + Novo Cliente
                </a>
            </div>
        </header>

        <main class="page-content">
            <?php require VIEWS_PATH . '/layouts/flash.php'; ?>

            <div class="card">
                <table style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align:left; border-bottom:1px solid var(--border);">
                            <th style="padding:12px; color:var(--text-muted); font-size:12px; text-transform:uppercase;">Nome</th>
                            <th style="padding:12px; color:var(--text-muted); font-size:12px; text-transform:uppercase;">Contato</th>
                            <th style="padding:12px; color:var(--text-muted); font-size:12px; text-transform:uppercase;">Status</th>
                            <th style="padding:12px; color:var(--text-muted); font-size:12px; text-transform:uppercase; text-align:right;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($customers)): ?>
                            <tr>
                                <td colspan="4" style="padding:40px; text-align:center; color:var(--text-muted);">Nenhum cliente cadastrado.</td>
                            </tr>
                        <?php else: foreach($customers as $c): ?>
                            <tr style="border-bottom:1px solid var(--border);">
                                <td style="padding:12px;">
                                    <div style="font-weight:600;"><?= e($c['nome']) ?></div>
                                    <div style="font-size:12px; color:var(--text-muted);"><?= e($c['cpf_cnpj']) ?></div>
                                </td>
                                <td style="padding:12px;">
                                    <div><?= e($c['email']) ?></div>
                                    <div style="font-size:12px; color:var(--text-muted);"><?= e($c['telefone']) ?></div>
                                </td>
                                <td style="padding:12px;">
                                    <span class="badge <?= $c['status'] === 'ativo' ? 'badge-success' : 'badge-warning' ?>" style="padding:4px 8px; border-radius:4px; font-size:11px; text-transform:uppercase; background: <?= $c['status'] === 'ativo' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(245, 158, 11, 0.1)' ?>; color: <?= $c['status'] === 'ativo' ? '#10b981' : '#f59e0b' ?>;">
                                        <?= ucfirst($c['status']) ?>
                                    </span>
                                </td>
                                <td style="padding:12px; text-align:right;">
                                    <a href="#" style="color:var(--text-muted); font-size:13px; text-decoration:none;">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>