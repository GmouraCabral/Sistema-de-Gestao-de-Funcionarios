<?php

require_once __DIR__ . '/../../config/Database.php';

class Funcionario
{
    private mysqli $db;
    private string $table = 'funcionarios';

    public ?int   $id              = null;
    public string $nome            = '';
    public string $cpf             = '';
    public string $data_nascimento = '';
    public string $telefone        = '';
    public string $email           = '';
    public string $endereco        = '';
    public int    $cargo_id        = 0;
    public float  $salario         = 0.00;
    public string $data_admissao   = '';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Validar CPF
    public static function validarCPF(string $cpf): bool
    {
        $cpf = preg_replace('/\D/', '', $cpf);

        if (strlen($cpf) !== 11) return false;

        // Rejeitar CPFs com todos os dígitos iguais
        if (preg_match('/^(\d)\1{10}$/', $cpf)) return false;

        // Calcular primeiro dígito verificador
        $soma = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma += intval($cpf[$i]) * (10 - $i);
        }
        $resto = $soma % 11;
        $digito1 = ($resto < 2) ? 0 : (11 - $resto);

        if (intval($cpf[9]) !== $digito1) return false;

        // Calcular segundo dígito verificador
        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += intval($cpf[$i]) * (11 - $i);
        }
        $resto = $soma % 11;
        $digito2 = ($resto < 2) ? 0 : (11 - $resto);

        return intval($cpf[10]) === $digito2;
    }

    // Validar data de nascimento
    public static function validarDataNascimento(string $data): bool|string
    {
        if (empty($data)) return "Data de nascimento é obrigatória.";

        $timestamp = strtotime($data);
        if ($timestamp === false) return "Data de nascimento inválida.";

        $dataNasc = new DateTime($data);
        $hoje = new DateTime();

        if ($dataNasc > $hoje) return "Data de nascimento não pode ser no futuro.";

        $idade = $hoje->diff($dataNasc)->y;
        if ($idade < 14) return "Funcionário deve ter no mínimo 14 anos.";
        if ($idade > 120) return "Data de nascimento inválida (idade superior a 120 anos).";

        return true;
    }

    // Verificar CPF duplicado
    public function cpfExiste(string $cpf, ?int $excluirId = null): bool
    {
        $cpfLimpo = preg_replace('/\D/', '', $cpf);
        $sql = "SELECT id FROM {$this->table} WHERE REPLACE(REPLACE(cpf, '.', ''), '-', '') = ?";
        $params = [$cpfLimpo];
        $types = "s";

        if ($excluirId) {
            $sql .= " AND id != ?";
            $params[] = $excluirId;
            $types .= "i";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // Pesquisar por nome e/ou CPF
    public function pesquisar(string $nome = '', string $cpf = ''): array
    {
        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($nome)) {
            $conditions[] = "f.nome LIKE ?";
            $params[] = "%{$nome}%";
            $types .= "s";
        }

        if (!empty($cpf)) {
            $cpfLimpo = preg_replace('/\D/', '', $cpf);
            $conditions[] = "REPLACE(REPLACE(f.cpf, '.', ''), '-', '') LIKE ?";
            $params[] = "%{$cpfLimpo}%";
            $types .= "s";
        }

        $where = '';
        if (!empty($conditions)) {
            $where = "WHERE " . implode(" AND ", $conditions);
        }

        $sql = "SELECT f.*, c.nome AS cargo_nome 
                FROM {$this->table} f 
                INNER JOIN cargos c ON f.cargo_id = c.id 
                {$where} 
                ORDER BY f.nome ASC";

        if (!empty($params)) {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Buscar por ID
    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT f.*, c.nome AS cargo_nome 
             FROM {$this->table} f 
             INNER JOIN cargos c ON f.cargo_id = c.id 
             WHERE f.id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }

    // Inserir
    public function inserir(): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (nome, cpf, data_nascimento, telefone, email, endereco, cargo_id, salario, data_admissao) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "sssssssds",
            $this->nome, $this->cpf, $this->data_nascimento,
            $this->telefone, $this->email, $this->endereco,
            $this->cargo_id, $this->salario, $this->data_admissao
        );
        return $stmt->execute();
    }

    // Atualizar
    public function atualizar(): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET nome=?, cpf=?, data_nascimento=?, telefone=?, email=?, endereco=?, cargo_id=?, salario=?, data_admissao=? WHERE id=?"
        );
        $stmt->bind_param(
            "ssssssidsi",
            $this->nome, $this->cpf, $this->data_nascimento,
            $this->telefone, $this->email, $this->endereco,
            $this->cargo_id, $this->salario, $this->data_admissao,
            $this->id
        );
        return $stmt->execute();
    }

    // Excluir
    public function excluir(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Relatório com filtros
    public function relatorio(string $nome = '', string $cargo = ''): array
    {
        $conditions = [];
        $params = [];
        $types = '';

        if (!empty($nome)) {
            $conditions[] = "f.nome LIKE ?";
            $params[] = "%{$nome}%";
            $types .= "s";
        }

        if (!empty($cargo)) {
            $conditions[] = "c.nome LIKE ?";
            $params[] = "%{$cargo}%";
            $types .= "s";
        }

        $where = '';
        if (!empty($conditions)) {
            $where = "WHERE " . implode(" AND ", $conditions);
        }

        $sql = "SELECT f.nome, f.telefone, c.nome AS cargo, f.salario 
                FROM {$this->table} f 
                INNER JOIN cargos c ON f.cargo_id = c.id 
                {$where} 
                ORDER BY f.nome ASC";

        if (!empty($params)) {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}
