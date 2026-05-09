<?php
/**
 * config/database.php
 * Conexão segura com MySQL via PDO
 * ─────────────────────────────────────────
 */

// ── Credenciais ──────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'erp');
define('DB_USER',    'erp');          // altere para seu usuário
define('DB_PASS',    'KFTPkKcGEiicF63C');              // altere para sua senha
define('DB_CHARSET', 'utf8mb4');

/**
 * Database - Singleton PDO
 * Garante uma única instância de conexão por requisição.
 */
class Database
{
    private static ?PDO $instance = null;

    /** Impede instanciação direta */
    private function __construct() {}
    private function __clone() {}

    /**
     * Retorna a instância PDO (cria se necessário).
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,   // prepared statements reais
                PDO::ATTR_PERSISTENT         => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Em produção, logar sem expor detalhes
                if (APP_DEBUG) {
                    throw new RuntimeException('Erro de conexão BD: ' . $e->getMessage(), 500, $e);
                }
                throw new RuntimeException('Serviço temporariamente indisponível.', 500);
            }
        }

        return self::$instance;
    }

    /**
     * Atalho: executa query preparada e retorna o Statement.
     *
     * @param string $sql    SQL com placeholders
     * @param array  $params Valores para bind
     */
    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
