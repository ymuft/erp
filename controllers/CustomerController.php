<?php
/**
 * controllers/CustomerController.php
 */

class CustomerController
{
    public function index(): void
    {
        auth_require();
        $customers = Customer::all();
        require VIEWS_PATH . '/customers/index.php';
    }

    public function create(): void
    {
        auth_require();
        require VIEWS_PATH . '/customers/create.php';
    }

    public function store(): void
    {
        auth_require();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/customers');
        }

        if (!csrf_validate()) {
            flash_set('error', 'Token de segurança inválido. Tente novamente.');
            redirect('/customers/create');
        }

        $nome = trim($_POST['nome'] ?? '');
        
        if (empty($nome)) {
            flash_set('error', 'O campo Nome é obrigatório.');
            redirect('/customers/create');
        }

        $data = [
            'nome'     => $nome,
            'email'    => trim($_POST['email'] ?? ''),
            'cpf_cnpj' => trim($_POST['cpf_cnpj'] ?? ''),
            'telefone' => trim($_POST['telefone'] ?? ''),
            'status'   => $_POST['status'] ?? 'ativo'
        ];

        try {
            Customer::create($data);
            flash_set('success', 'Cliente cadastrado com sucesso!');
            redirect('/customers');
        } catch (Exception $e) {
            flash_set('error', 'Erro ao salvar cliente: ' . $e->getMessage());
            redirect('/customers/create');
        }
    }
}