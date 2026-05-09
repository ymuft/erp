<?php
/**
 * controllers/AuthController.php
 * Controla login, logout e proteção de rotas
 * ─────────────────────────────────────────
 */

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ── Exibe formulário de login ────────────────────────────

    public function showLogin(): void
    {
        auth_guest('/views/dashboard/index.php');
        $flash = flash_get();
        require VIEWS_PATH . '/auth/login.php';
    }

    // ── Processa POST do formulário ──────────────────────────

    public function processLogin(): void
    {
        // Validação CSRF
        if (!csrf_validate()) {
            flash_set('error', 'Token de segurança inválido. Tente novamente.');
            redirect('/views/auth/login.php');
        }

        $email = trim(filter_input(INPUT_POST, 'email',  FILTER_SANITIZE_EMAIL)  ?? '');
        $senha = trim(filter_input(INPUT_POST, 'senha',  FILTER_DEFAULT)          ?? '');

        // ── Validação básica ─────────────────────────────────
        $errors = [];

        if (empty($email)) {
            $errors[] = 'O campo e-mail é obrigatório.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Informe um e-mail válido.';
        }

        if (empty($senha)) {
            $errors[] = 'O campo senha é obrigatório.';
        } elseif (strlen($senha) < 6) {
            $errors[] = 'A senha deve ter pelo menos 6 caracteres.';
        }

        if (!empty($errors)) {
            foreach ($errors as $err) {
                flash_set('error', $err);
            }
            redirect('/views/auth/login.php');
        }

        // ── Autenticação ─────────────────────────────────────
        $user = $this->userModel->authenticate($email, $senha);

        if ($user === null) {
            // Mensagem genérica (não revela qual campo errou)
            flash_set('error', 'E-mail ou senha incorretos.');
            redirect('/views/auth/login.php');
        }

        // ── Persiste sessão ──────────────────────────────────
        session_regenerate_id(true); // previne session fixation

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_nome']  = $user['nome'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_cargo'] = $user['cargo'];
        $_SESSION['_created']   = time();

        flash_set('success', 'Bem-vindo(a), ' . $user['nome'] . '!');
        redirect('/views/dashboard/index.php');
    }

    // ── Logout ───────────────────────────────────────────────

    public function logout(): void
    {
        // Destroi todos os dados da sessão
        $_SESSION = [];

        // Invalida o cookie de sessão
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        flash_set('success', 'Você saiu do sistema com segurança.');
        redirect('/views/auth/login.php');
    }
}
