<?php

require_once __DIR__ . '/../models/Funcionario.php';

class RelatorioController
{
    private Funcionario $model;

    public function __construct()
    {
        $this->model = new Funcionario();
    }

    public function index(): void
    {
        $filtroNome = trim($_GET['filtro_nome'] ?? '');
        $filtroCargo = trim($_GET['filtro_cargo'] ?? '');

        $funcionarios = $this->model->relatorio($filtroNome, $filtroCargo);

        // Calcular total de salários
        $totalSalario = array_sum(array_column($funcionarios, 'salario'));

        require_once __DIR__ . '/../views/relatorio/index.php';
    }
}
