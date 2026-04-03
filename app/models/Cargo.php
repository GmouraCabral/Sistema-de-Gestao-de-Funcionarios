<?php

require_once __DIR__ . '/../../config/Database.php';

class Cargo
{
    private mysqli $db;
    private string $table = 'cargos';

    public ?int    $id          = null;
    public string  $nome        = '';
    public string  $descricao   = '';
    public float   $salario_base = 0.00;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Listar todos
    public function listarTodos(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY nome ASC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Pesquisar por nome
    public function pesquisarPorNome(string $nome): array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE nome LIKE ? ORDER BY nome ASC");
        $param = "%{$nome}%";
        $stmt->bind_param("s", $param);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Buscar por ID
    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }

    // Inserir
    public function inserir(): bool
    {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (nome, descricao, salario_base) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $this->nome, $this->descricao, $this->salario_base);
        return $stmt->execute();
    }

    // Atualizar
    public function atualizar(): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET nome = ?, descricao = ?, salario_base = ? WHERE id = ?");
        $stmt->bind_param("ssdi", $this->nome, $this->descricao, $this->salario_base, $this->id);
        return $stmt->execute();
    }

    // Excluir
    public function excluir(int $id): bool|string
    {
        // Verificar se há funcionários vinculados
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM funcionarios WHERE cargo_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if ($row['total'] > 0) {
            return "Não é possível excluir: existem {$row['total']} funcionário(s) vinculado(s) a este cargo.";
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}