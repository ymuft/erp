<?php
/**
 * views/errors/404.php
 * Página de erro 404
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Página não encontrada</title>
    <link rel="stylesheet" href="<?= defined('APP_URL') ? APP_URL : '' ?>/assets/css/style.css">
    <style>
        body {
            background: #0f1117;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }
        .error-code {
            font-size: 96px;
            font-weight: 900;
            color: #1e2130;
            font-family: var(--font-mono);
            line-height: 1;
            margin-bottom: 12px;
        }
        .error-msg { font-size: 18px; color: rgba(255,255,255,.4); margin-bottom: 28px; }
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: var(--accent);
            color: #fff;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 14px;
            transition: background .2s;
        }
        .back-btn:hover { background: #4f46e5; }
    </style>
</head>
<body>
    <div>
        <div class="error-code">404</div>
        <div class="error-msg">Página não encontrada</div>
        <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>" class="back-btn">
            ← Voltar ao início
        </a>
    </div>
</body>
</html>
