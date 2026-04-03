<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão de Funcionários</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">
            <div class="nav-logo">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                    <rect width="28" height="28" rx="6" fill="#2563eb"/>
                    <path d="M7 9h14M7 14h10M7 19h14" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
            </div>
            <a href="index.php" class="brand-text">SGF <span>Sistema de Gestão</span></a>
        </div>
        <div class="nav-menu">
            <div class="nav-dropdown">
                <button class="nav-btn <?= in_array($paginaAtual ?? '', ['cargo', 'funcionario']) ? 'active' : '' ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                    </svg>
                    Cadastro
                    <svg class="chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="dropdown-content">
                    <a href="index.php?page=cargo" class="<?= ($paginaAtual ?? '') === 'cargo' ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="18" rx="2"/><path d="M8 7h8M8 12h6M8 17h4"/>
                        </svg>
                        Cargo
                    </a>
                    <a href="index.php?page=funcionario" class="<?= ($paginaAtual ?? '') === 'funcionario' ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="4"/><path d="M5 21c0-4 3-7 7-7s7 3 7 7"/>
                        </svg>
                        Funcionário
                    </a>
                </div>
            </div>
            <a href="index.php?page=relatorio" class="nav-btn <?= ($paginaAtual ?? '') === 'relatorio' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 3v18h18"/><path d="M7 16l4-6 4 3 5-7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Relatório
            </a>
        </div>
    </nav>

    <main class="container">
        <?php if (isset($content)) echo $content; ?>
    </main>

    <footer class="footer">
        <p>Sistema de Gestão de Funcionários &copy; <?= date('Y') ?> — Desenvolvido com PHP + MySQL + MVC</p>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
