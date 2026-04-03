<?php

require_once __DIR__ . '/../models/Funcionario.php';
require_once __DIR__ . '/../models/Cargo.php';

class FuncionarioController
{
    private Funcionario $model;
    private Cargo $cargoModel;

    public function __construct()
    {
        $this->model = new Funcionario();
        $this->cargoModel = new Cargo();
    }

    // Página principal
    public function index(): void
    {
        $funcionarios = [];
        $pesquisaNome = '';
        $pesquisaCpf = '';
        $cargos = $this->cargoModel->listarTodos();
        $mensagem = $_SESSION['mensagem'] ?? null;
        $tipoMensagem = $_SESSION['tipo_mensagem'] ?? 'info';
        unset($_SESSION['mensagem'], $_SESSION['tipo_mensagem']);

        if (isset($_GET['pesquisa_nome']) || isset($_GET['pesquisa_cpf'])) {
            $pesquisaNome = trim($_GET['pesquisa_nome'] ?? '');
            $pesquisaCpf = trim($_GET['pesquisa_cpf'] ?? '');
            $funcionarios = $this->model->pesquisar($pesquisaNome, $pesquisaCpf);
        }

        require_once __DIR__ . '/../views/funcionario/index.php';
    }

    // Buscar por ID (AJAX)
    public function buscar(): void
    {
        header('Content-Type: application/json');

        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['erro' => 'ID inválido']);
            return;
        }

        $funcionario = $this->model->buscarPorId($id);
        if ($funcionario) {
            echo json_encode($funcionario);
        } else {
            echo json_encode(['erro' => 'Funcionário não encontrado']);
        }
    }

    // Salvar
    public function salvar(): void
    {
        $id = intval($_POST['id'] ?? 0);

        $this->model->nome            = trim($_POST['nome'] ?? '');
        $this->model->cpf             = trim($_POST['cpf'] ?? '');
        $this->model->data_nascimento = trim($_POST['data_nascimento'] ?? '');
        $this->model->telefone        = trim($_POST['telefone'] ?? '');
        $this->model->email           = trim($_POST['email'] ?? '');
        $this->model->endereco        = trim($_POST['endereco'] ?? '');
        $this->model->cargo_id        = intval($_POST['cargo_id'] ?? 0);
        $this->model->salario         = floatval(str_replace(['.', ','], ['', '.'], $_POST['salario'] ?? '0'));
        $this->model->data_admissao   = trim($_POST['data_admissao'] ?? '');

        // Validações
        if (empty($this->model->nome)) {
            $this->setMensagem('O nome do funcionário é obrigatório.', 'erro');
            $this->redirect('funcionario');
            return;
        }

        // Validar CPF
        if (!Funcionario::validarCPF($this->model->cpf)) {
            $this->setMensagem('CPF inválido. Verifique o número informado.', 'erro');
            $this->redirect('funcionario');
            return;
        }

        // CPF duplicado
        if ($this->model->cpfExiste($this->model->cpf, $id > 0 ? $id : null)) {
            $this->setMensagem('Já existe um funcionário cadastrado com este CPF.', 'erro');
            $this->redirect('funcionario');
            return;
        }

        // Validar data de nascimento
        $validacaoData = Funcionario::validarDataNascimento($this->model->data_nascimento);
        if ($validacaoData !== true) {
            $this->setMensagem($validacaoData, 'erro');
            $this->redirect('funcionario');
            return;
        }

        if ($this->model->cargo_id <= 0) {
            $this->setMensagem('Selecione um cargo válido.', 'erro');
            $this->redirect('funcionario');
            return;
        }

        if (empty($this->model->data_admissao)) {
            $this->setMensagem('A data de admissão é obrigatória.', 'erro');
            $this->redirect('funcionario');
            return;
        }

        if ($id > 0) {
            $this->model->id = $id;
            $resultado = $this->model->atualizar();
            $msg = $resultado ? 'Funcionário atualizado com sucesso!' : 'Erro ao atualizar funcionário.';
        } else {
            $resultado = $this->model->inserir();
            $msg = $resultado ? 'Funcionário cadastrado com sucesso!' : 'Erro ao cadastrar funcionário.';
        }

        $this->setMensagem($msg, $resultado ? 'sucesso' : 'erro');
        $this->redirect('funcionario');
    }

    // Excluir
    public function excluir(): void
    {
        $id = intval($_POST['id'] ?? 0);

        if ($id <= 0) {
            $this->setMensagem('ID inválido para exclusão.', 'erro');
            $this->redirect('funcionario');
            return;
        }

        $resultado = $this->model->excluir($id);
        $this->setMensagem(
            $resultado ? 'Funcionário excluído com sucesso!' : 'Erro ao excluir funcionário.',
            $resultado ? 'sucesso' : 'erro'
        );
        $this->redirect('funcionario');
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
