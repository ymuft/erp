<?php
/**
 * models/User.php
 * Model de usuário — encapsula todas as queries da tabela `users`
 * ─────────────────────────────────────────────────────────────
 */

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ── Leitura ──────────────────────────────────────────────

    /**
     * Busca usuário por e-mail (usado no login).
     *
     * @param string $email
     * @return array|null  Linha da tabela ou null se não encontrado
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nome, email, senha, cargo, status
               FROM users
              WHERE email = :email
              LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Busca usuário por ID.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nome, email, cargo, status, ultimo_login, created_at
               FROM users
              WHERE id = :id
              LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    // ── Escrita ──────────────────────────────────────────────

    /**
     * Registra data/hora do último login.
     */
    public function updateLastLogin(int $id): void
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET ultimo_login = NOW() WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
    }

    /**
     * Cria novo usuário.
     *
     * @param array $data ['nome', 'email', 'senha'(plain), 'cargo']
     * @return int  ID do usuário inserido
     */
    public function create(array $data): int
    {
        $hash = password_hash($data['senha'], PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);

        $stmt = $this->db->prepare(
            'INSERT INTO users (nome, email, senha, cargo, status)
             VALUES (:nome, :email, :senha, :cargo, 1)'
        );
        $stmt->execute([
            ':nome'  => $data['nome'],
            ':email' => $data['email'],
            ':senha' => $hash,
            ':cargo' => $data['cargo'] ?? 'Usuário',
        ]);

        return (int) $this->db->lastInsertId();
    }

    // ── Autenticação ─────────────────────────────────────────

    /**
     * Tenta autenticar e-mail + senha.
     * Retorna array do usuário em sucesso, null em falha.
     *
     * @param string $email
     * @param string $senhaPlain Senha em texto claro
     */
    public function authenticate(string $email, string $senhaPlain): ?array
    {
        $user = $this->findByEmail($email);

        if ($user === null) {
            return null; // e-mail não existe
        }

        if ((int)$user['status'] !== 1) {
            return null; // usuário inativo
        }

        if (!password_verify($senhaPlain, $user['senha'])) {
            return null; // senha errada
        }

        // Rehash automático se o custo mudou
        if (password_needs_rehash($user['senha'], PASSWORD_BCRYPT, ['cost' => PASSWORD_COST])) {
            $newHash = password_hash($senhaPlain, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
            $this->db->prepare('UPDATE users SET senha = ? WHERE id = ?')
                     ->execute([$newHash, $user['id']]);
        }

        $this->updateLastLogin((int)$user['id']);

        return $user;
    }
}
