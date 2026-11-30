<?php
require_once 'config/auth.php';
$raiz = '';
require_once 'includes/header.php';


$concluidas = ehAluno() ? aulasConcluidas($conexao) : 0;
$proxima    = min($concluidas + 1, TOTAL_AULAS);
?>

<section class="hero">
    <div>
        <h1>Matrizes, determinantes e sistemas, uma aula de cada vez</h1>
        <p>
            Cinco aulas em sequência e um simulado com correção automática, para o 2º ano do ensino médio.
            Conclua uma aula para liberar a próxima.
        </p>

        <div class="hero-acoes">
            <?php if (ehAluno()): ?>
                <?php if ($concluidas >= TOTAL_AULAS): ?>
                    <a href="aluno/prova1.php" class="btn btn-primario btn-grande">Fazer o simulado</a>
                    <a href="aluno/aula1.php" class="btn btn-grande">Rever as aulas</a>
                <?php else: ?>
                    <a href="aluno/aula<?= $proxima ?>.php" class="btn btn-primario btn-grande"><?= $concluidas == 0 ? 'Começar a aula 1' : 'Continuar na aula ' . $proxima ?></a>
                    <a href="aluno/prova1.php" class="btn btn-grande">Fazer o simulado</a>
                <?php endif; ?>
            <?php elseif (ehProfessor()): ?>
                <a href="professor/listar.php" class="btn btn-primario btn-grande">Gerenciar questões</a>
            <?php else: ?>
                <a href="aluno/cadastro.php" class="btn btn-primario btn-grande">Criar conta de aluno</a>
                <a href="aluno/login.php" class="btn btn-grande">Já tenho conta</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Matriz decorativa (só visual) -->
    <div class="matriz" aria-hidden="true">
        <span class="d">2</span><span>&minus;1</span><span>0</span>
        <span>&minus;1</span><span class="d">2</span><span>&minus;1</span>
        <span>0</span><span>&minus;1</span><span class="d">2</span>
    </div>
</section>

<section class="secao" id="aulas">
    <h2 class="titulo-secao">Aulas</h2>
    <p class="secao-intro">As aulas são liberadas em ordem: ao finalizar uma, a próxima é liberada.</p>

    <div class="cards-grid">
        <?php for ($i = 1; $i <= TOTAL_AULAS; $i++): ?>
            <?php
            if (ehAluno()) {
                if ($concluidas >= $i)         { $rotulo = 'Concluída'; $classe = 'badge-ok';   $link = "aluno/aula$i.php"; }
                elseif ($concluidas == $i - 1) { $rotulo = 'Liberada';  $classe = '';           $link = "aluno/aula$i.php"; }
                else                           { $rotulo = 'Bloqueada'; $classe = 'badge-mudo'; $link = ''; }
            } elseif (ehProfessor()) {
                $rotulo = 'Área do aluno'; $classe = 'badge-mudo'; $link = '';
            } else {
                $rotulo = 'Entre para assistir'; $classe = 'badge-mudo'; $link = 'aluno/login.php';
            }
            ?>

            <?php if ($link !== ''): ?><a href="<?= $link ?>" class="card"><?php else: ?><div class="card card-bloqueado"><?php endif; ?>
                <div class="card-capa">
                    <span class="capa-numero" aria-hidden="true"><?= $i ?></span>
                    <span class="badge card-status <?= $classe ?>"><?= $rotulo ?></span>
                </div>
                <div class="card-corpo">
                    <h3 class="card-nome">Aula <?= $i ?>: <?= htmlspecialchars($AULAS[$i]['titulo']) ?></h3>
                    <p class="card-desc"><?= htmlspecialchars($AULAS[$i]['descricao']) ?></p>
                </div>
            <?php if ($link !== ''): ?></a><?php else: ?></div><?php endif; ?>
        <?php endfor; ?>
    </div>
</section>

<section class="secao">
    <h2 class="titulo-secao">Simulado</h2>
    <div class="painel">
        <p>
            Cada prova tem 10 questões sorteadas entre as 30 do banco, com alternativas de A até E.
            Ao enviar, você vê acertos, erros e nota.
        </p>
        <?php if (ehAluno()): ?>
            <a href="aluno/prova1.php" class="btn btn-primario">Fazer o simulado</a>
        <?php elseif (!ehProfessor()): ?>
            <a href="aluno/login.php" class="btn btn-primario">Entrar para fazer</a>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
