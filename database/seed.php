<?php
/**
 * database/seed.php
 * Gera o hash correto da senha e exibe o SQL para inserção
 * 
 * USO: php database/seed.php
 * (execute apenas uma vez para obter o hash correto)
 */

$senha = 'Admin@123';
$hash  = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 12]);

echo "Hash gerado para '{$senha}':\n";
echo $hash . "\n\n";

echo "SQL para inserção do administrador:\n";
echo "------------------------------------\n";
echo "INSERT INTO users (nome, email, senha, cargo, status) VALUES (\n";
echo "    'Administrador',\n";
echo "    'admin@sistema.com',\n";
echo "    '{$hash}',\n";
echo "    'Administrador',\n";
echo "    1\n";
echo ");\n\n";

echo "Verificação: ";
echo password_verify($senha, $hash) ? "✓ Hash válido\n" : "✗ Hash inválido\n";
