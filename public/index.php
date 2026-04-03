<?php

session_start();

// Autoload dos controllers
require_once __DIR__ . '/../app/controllers/CargoController.php';
require_once __DIR__ . '/../app/controllers/FuncionarioController.php';
require_once __DIR__ . '/../app/controllers/RelatorioController.php';

// Roteamento simples
$page   = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

$paginaAtual = $page;

// Buffer de saída para injetar no layout
ob_start();

switch ($page) {
    case 'cargo':
        $controller = new CargoController();
        match ($action) {
            'salvar'  => $controller->salvar(),
            'excluir' => $controller->excluir(),
            'buscar'  => $controller->buscar(),
            default   => $controller->index(),
        };
        break;

    case 'funcionario':
        $controller = new FuncionarioController();
        match ($action) {
            'salvar'  => $controller->salvar(),
            'excluir' => $controller->excluir(),
            'buscar'  => $controller->buscar(),
            default   => $controller->index(),
        };
        break;

    case 'relatorio':
        $controller = new RelatorioController();
        $controller->index();
        break;

    default:
        require_once __DIR__ . '/../app/views/index.php';
        break;
}

// Se a ação retornou JSON (buscar), não renderizar layout
if ($action === 'buscar') {
    ob_end_flush();
    exit;
}

$content = ob_get_clean();
require_once __DIR__ . '/../app/views/layouts/main.php';
