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
    <title>Novo Cliente — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php require VIEWS_PATH . '/layouts/sidebar.php'; ?>

    <div class="app-content">
        <header class="topbar">
            <span class="topbar-title">Novo Cliente</span>
            <div class="topbar-right">
                <a href="<?= APP_URL ?>/customers" class="btn" style="text-decoration:none; color:var(--text-muted); padding:8px 16px; border-radius:6px; background:var(--bg-lighter);">Voltar</a>
            </div>
        </header>

        <main class="page-content">
            <?php require VIEWS_PATH . '/layouts/flash.php'; ?>

            <div class="card" style="max-width: 600px; margin: 0 auto;">
                <form action="<?= APP_URL ?>/customers/store" method="POST" style="display:flex; flex-direction:column; gap:20px;">
                    
                    <?= csrf_field() ?>

                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <label style="font-size:13px; font-weight:600; color:var(--text-primary);">Nome Completo / Razão Social <span style="color:red;">*</span></label>
                        <input type="text" name="nome" required style="padding:12px; border-radius:6px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-primary); outline:none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                    </div>

                    <div style="display:flex; gap:16px; flex-wrap:wrap;">
                        <div style="display:flex; flex-direction:column; gap:8px; flex:1; min-width:200px;">
                            <label style="font-size:13px; font-weight:600; color:var(--text-primary);">E-mail</label>
                            <input type="email" name="email" style="padding:12px; border-radius:6px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-primary); outline:none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                        </div>
                        <div style="display:flex; flex-direction:column; gap:8px; flex:1; min-width:200px;">
                            <label style="font-size:13px; font-weight:600; color:var(--text-primary);">Telefone</label>
                            <input type="text" name="telefone" style="padding:12px; border-radius:6px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-primary); outline:none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                        </div>
                    </div>

                    <div style="display:flex; gap:16px; flex-wrap:wrap;">
                        <div style="display:flex; flex-direction:column; gap:8px; flex:1; min-width:200px;">
                            <label style="font-size:13px; font-weight:600; color:var(--text-primary);">CPF / CNPJ</label>
                            <input type="text" name="cpf_cnpj" style="padding:12px; border-radius:6px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-primary); outline:none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                        </div>
                        <div style="display:flex; flex-direction:column; gap:8px; flex:1; min-width:200px;">
                            <label style="font-size:13px; font-weight:600; color:var(--text-primary);">Status</label>
                            <select name="status" style="padding:12px; border-radius:6px; border:1px solid var(--border); background:var(--bg-main); color:var(--text-primary); outline:none; transition: border 0.3s; cursor:pointer;" onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                                <option value="ativo">Ativo</option>
                                <option value="inativo">Inativo</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-indigo" style="margin-top:16px; padding:14px; background:var(--accent); color:white; border:none; border-radius:6px; font-weight:600; cursor:pointer; font-size:14px; transition: opacity 0.3s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                        Salvar Cliente
                    </button>
                </form>
            </div>
        </main>
    </div>
</div>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>