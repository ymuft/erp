<?php
/**
 * config/session.php
 * Gerenciamento de sessão e mensagens flash
 * ─────────────────────────────────────────
 */

/**
 * Inicializa a sessão com configurações seguras.
 * Deve ser chamado UMA vez, antes de qualquer output.
 */
function session_init(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return; // já iniciada
    }

    session_name(SESSION_NAME);

    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'domain'   => '',
        'secure'   => SESSION_SECURE,
        'httponly' => SESSION_HTTP_ONLY,
        'samesite' => 'Lax',
    ]);

    session_start();

    // Regenera ID a cada 30 min para evitar fixação de sessão
    if (!isset($_SESSION['_created'])) {
        $_SESSION['_created'] = time();
    } elseif (time() - $_SESSION['_created'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['_created'] = time();
    }
}

// ── Autenticação ─────────────────────────────────────────────

/**
 * Verifica se o usuário está autenticado.
 */
function auth_check(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Retorna dados do usuário logado ou null.
 */
function auth_user(): ?array
{
    if (!auth_check()) {
        return null;
    }

    return [
        'id'    => $_SESSION['user_id']    ?? null,
        'nome'  => $_SESSION['user_nome']  ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'cargo' => $_SESSION['user_cargo'] ?? '',
    ];
}

/**
 * Middleware: redireciona para login se não autenticado.
 */
function auth_require(string $redirect = '/index.php'): void
{
    if (!auth_check()) {
        flash_set('error', 'Você precisa estar logado para acessar esta página.');
        redirect($redirect);
    }
}

/**
 * Middleware: redireciona para dashboard se já autenticado.
 */
function auth_guest(string $redirect = '/dashboard/index.php'): void
{
    if (auth_check()) {
        redirect($redirect);
    }
}

// ── Flash Messages ───────────────────────────────────────────

/**
 * Armazena uma mensagem flash na sessão.
 *
 * @param string $type    'success' | 'error' | 'warning' | 'info'
 * @param string $message Texto da mensagem
 */
function flash_set(string $type, string $message): void
{
    $_SESSION['_flash'][$type][] = $message;
}

/**
 * Retorna e limpa todas as mensagens flash.
 *
 * @return array<string, array<string>>
 */
function flash_get(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}

/**
 * Verifica se há mensagens flash de determinado tipo.
 */
function flash_has(string $type): bool
{
    return !empty($_SESSION['_flash'][$type]);
}

// ── Helpers gerais ───────────────────────────────────────────

/**
 * Redireciona para uma URL (relativa ao APP_URL ou absoluta).
 */
function redirect(string $url): never
{
    // URL relativa → prefixar com APP_URL
    if (!str_starts_with($url, 'http')) {
        $url = rtrim(APP_URL, '/') . '/' . ltrim($url, '/');
    }
    header('Location: ' . $url);
    exit;
}

/**
 * Sanitiza string para output HTML seguro.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Gera token CSRF e armazena na sessão.
 */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(CSRF_TOKEN_LEN));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Valida token CSRF enviado no formulário.
 */
function csrf_validate(): bool
{
    $token = $_POST['_csrf_token'] ?? '';
    return hash_equals($_SESSION['_csrf_token'] ?? '', $token);
}

/**
 * Retorna campo hidden com token CSRF pronto para forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}
