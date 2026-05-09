-- ============================================================
-- CRM/ERP Sistema - Schema do Banco de Dados
-- Versão: 1.0 | Etapa: Base / Autenticação
-- ============================================================

CREATE DATABASE IF NOT EXISTS crm_erp
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE crm_erp;

-- ------------------------------------------------------------
-- Tabela: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(120)    NOT NULL,
    email       VARCHAR(180)    NOT NULL,
    senha       VARCHAR(255)    NOT NULL,
    cargo       VARCHAR(80)     NOT NULL DEFAULT 'Usuário',
    status      TINYINT(1)      NOT NULL DEFAULT 1 COMMENT '1=ativo, 0=inativo',
    avatar      VARCHAR(255)        NULL DEFAULT NULL,
    ultimo_login DATETIME           NULL DEFAULT NULL,
    created_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Usuário administrador padrão
-- Senha: Admin@123 (gerada com password_hash)
-- ------------------------------------------------------------
INSERT INTO users (nome, email, senha, cargo, status) VALUES
(
    'Administrador',
    'admin@sistema.com',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: Admin@123
    'Administrador',
    1
);

-- Substitua o hash acima pelo gerado via: password_hash('Admin@123', PASSWORD_BCRYPT, ['cost'=>12])
-- O hash acima é apenas um placeholder seguro para exemplo.

-- ------------------------------------------------------------
-- Tabela: flash_messages (persistência entre redirects)
-- Alternativa: guardar na sessão (implementação padrão)
-- ------------------------------------------------------------
-- Nota: usamos $_SESSION['flash'] — sem tabela extra nesta etapa.

-- ============================================================
-- FIM DO SCHEMA - Etapa 1
-- ============================================================
