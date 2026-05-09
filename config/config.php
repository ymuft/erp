<?php
/**
 * config/config.php
 * Configuração central do sistema CRM/ERP
 * ─────────────────────────────────────────
 */

// ── Ambiente ────────────────────────────────────────────────
define('APP_ENV',     'development');   // 'development' | 'production'
define('APP_DEBUG',   APP_ENV === 'development');

// ── Aplicação ───────────────────────────────────────────────
define('APP_NAME',    'CRM/ERP Sistema');
define('APP_VERSION', '1.0.0');
define('APP_URL',     'http://uplar.cloud/f');

// ── Caminhos absolutos ──────────────────────────────────────
define('BASE_PATH',   dirname(__DIR__));
define('CONFIG_PATH', BASE_PATH . '/config');
define('VIEWS_PATH',  BASE_PATH . '/views');
define('ASSETS_PATH', BASE_PATH . '/assets');
define('UPLOADS_PATH',BASE_PATH . '/uploads');

// ── Sessão ──────────────────────────────────────────────────
define('SESSION_NAME',     'crm_session');
define('SESSION_LIFETIME', 7200);   // 2 horas em segundos
define('SESSION_SECURE',   false);  // true em HTTPS (produção)
define('SESSION_HTTP_ONLY',true);

// ── Segurança ────────────────────────────────────────────────
define('PASSWORD_COST', 12);        // custo do bcrypt
define('CSRF_TOKEN_LEN', 32);

// ── Fuso horário ─────────────────────────────────────────────
define('APP_TIMEZONE', 'America/Sao_Paulo');
date_default_timezone_set(APP_TIMEZONE);

// ── Exibição de erros ────────────────────────────────────────
if (APP_DEBUG) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
