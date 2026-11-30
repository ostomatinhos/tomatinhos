<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/aulas.php';
require_once __DIR__ . '/matematica.php';

$paginaAtual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamma Academy - Cursos de Matemática</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234fd6cf'/%3E%3Cpath d='M9 8h14v4.5H13.5V24H9z' fill='%2304211f'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $raiz ?>css/style.css">
</head>
<body>

<header>
    <div class="container header-inner">
        <a href="<?= $raiz ?>index.php" class="logo">
            <svg class="logo-marca" viewBox="0 0 20 20" aria-hidden="true"><path fill="currentColor" d="M3 2h14v4H7.5v12H3z"/></svg>
            <span>Gamma <strong>Academy</strong></span>
        </a>

        <nav>
            <?php if (ehAluno()): ?>
                <a href="<?= $raiz ?>index.php#aulas" class="<?= strpos($paginaAtual, 'aula') === 0 ? 'ativo' : '' ?>">Aulas</a>
                <a href="<?= $raiz ?>aluno/prova1.php" class="<?= in_array($paginaAtual, ['prova1.php', 'corrigir.php']) ? 'ativo' : '' ?>">Simulado</a>
                <a href="<?= $raiz ?>logout.php">Sair (<?= htmlspecialchars($_SESSION['usuario_nome']) ?>)</a>

            <?php elseif (ehProfessor()): ?>
                <a href="<?= $raiz ?>professor/listar.php" class="<?= $paginaAtual === 'listar.php' ? 'ativo' : '' ?>">Questões</a>
                <a href="<?= $raiz ?>professor/cadastrar.php" class="<?= $paginaAtual === 'cadastrar.php' ? 'ativo' : '' ?>">Nova questão</a>
                <a href="<?= $raiz ?>logout.php">Sair (<?= htmlspecialchars($_SESSION['usuario_nome']) ?>)</a>

            <?php else: ?>
                <a href="<?= $raiz ?>aluno/login.php" class="<?= $paginaAtual === 'login.php' ? 'ativo' : '' ?>">Entrar</a>
                <a href="<?= $raiz ?>professor/login.php">Área do professor</a>
                <a href="<?= $raiz ?>aluno/cadastro.php" class="nav-destaque">Cadastrar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
