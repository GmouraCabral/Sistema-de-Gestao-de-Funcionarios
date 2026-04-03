<?php

require_once __DIR__ . '/../models/Cargo.php';

class CargoController
{
    private Cargo $model;

    public function __construct()
    {
        $this->model = new Cargo();
    }

    // Página principal de cargos
    public function index(): void
    {
        $cargos = [];
        $pesquisa = '';
        $mensagem = $_SESSION['mensagem'] ?? null;
        $tipoMensagem = $_SESSION['tipo_mensagem'] ?? 'info';
        unset($_SESSION['mensagem'], $_SESSION['tipo_mensagem']);

        if (isset($_GET['pesquisa'])) {
            $pesquisa = trim($_GET['pesquisa']);
            $cargos = $this->model->pesquisarPorNome($pesquisa);
        }

        require_once __DIR__ . '/../views/cargo/index.php';
    }

    // Buscar cargo por ID (AJAX)
    public function buscar(): void
    {
        header('Content-Type: application/json');

        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['erro' => 'ID inválido']);
            return;
        }

        $cargo = $this->model->buscarPorId($id);
        if ($cargo) {
            echo json_encode($cargo);
        } else {
            echo json_encode(['erro' => 'Cargo não encontrado']);
        }
    }

    // Salvar (inserir ou atualizar)
    public function salvar(): void
    {
        $id = intval($_POST['id'] ?? 0);
        $this->model->nome = trim($_POST['nome'] ?? '');
        $this->model->descricao = trim($_POST['descricao'] ?? '');
        $this->model->salario_base = floatval(str_replace(['.', ','], ['', '.'], $_POST['salario_base'] ?? '0'));

        // Validações
        if (empty($this->model->nome)) {
            $this->setMensagem('O nome do cargo é obrigatório.', 'erro');
            $this->redirect('cargo');
            return;
        }

        if ($this->model->salario_base < 0) {
            $this->setMensagem('O salário base não pode ser negativo.', 'erro');
            $this->redirect('cargo');
            return;
        }

        if ($id > 0) {
            $this->model->id = $id;
            $resultado = $this->model->atualizar();
            $msg = $resultado ? 'Cargo atualizado com sucesso!' : 'Erro ao atualizar cargo.';
        } else {
            $resultado = $this->model->inserir();
            $msg = $resultado ? 'Cargo cadastrado com sucesso!' : 'Erro ao cadastrar cargo.';
        }

        $this->setMensagem($msg, $resultado ? 'sucesso' : 'erro');
        $this->redirect('cargo');
    }

    // Excluir
    public function excluir(): void
    {
        $id = intval($_POST['id'] ?? 0);

        if ($id <= 0) {
            $this->setMensagem('ID inválido para exclusão.', 'erro');
            $this->redirect('cargo');
            return;
        }

        $resultado = $this->model->excluir($id);

        if ($resultado === true) {
            $this->setMensagem('Cargo excluído com sucesso!', 'sucesso');
        } else {
            $this->setMensagem(is_string($resultado) ? $resultado : 'Erro ao excluir cargo.', 'erro');
        }

        $this->redirect('cargo');
    }

    private function setMensagem(string $msg, string $tipo): void
    {
        $_SESSION['mensagem'] = $msg;
        $_SESSION['tipo_mensagem'] = $tipo;
    }

    private function redirect(string $page): void
    {
        header("Location: index.php?page={$page}");
        exit;
    }
}