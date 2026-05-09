<?php
/**
 * models/Customer.php
 */

class Customer
{
    public static function all(): array
    {
        return Database::query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
    }

    public static function create(array $data): bool
    {
        $sql = "INSERT INTO customers (nome, email, cpf_cnpj, telefone, status) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = Database::query($sql, [
            $data['nome'],
            $data['email'] ?? null,
            $data['cpf_cnpj'] ?? null,
            $data['telefone'] ?? null,
            $data['status'] ?? 'ativo'
        ]);

        return $stmt->rowCount() > 0;
    }
}