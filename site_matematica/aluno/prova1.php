<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirAluno();

$raiz = '../';


if (!isset($_SESSION['prova'])) {
    $stmt = $conexao->query("SELECT id FROM questoes ORDER BY RAND() LIMIT 10");
    $_SESSION['prova'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
}


$questoes = [];
foreach ($_SESSION['prova'] as $idQuestao) {
    $stmt = $conexao->prepare("SELECT * FROM questoes WHERE id = ?");
    $stmt->execute([$idQuestao]);
    $questao = $stmt->fetch();

    if ($questao) {
        $questoes[] = $questao;
    }
}

require_once '../includes/header.php';
?>

<h1>Simulado</h1>

<?php if (empty($questoes)): ?>
    <div class="empty-state"><p>Não há questões cadastradas.</p></div>
<?php else: ?>

    <p class="secao-intro">Marque uma alternativa em cada questão e envie no final para ver sua nota.</p>

    <form method="POST" action="corrigir.php">

        <?php foreach ($questoes as $indice => $q): ?>
            <div class="questao" role="radiogroup" aria-labelledby="q<?= $q['id'] ?>">
                <h3 class="questao-titulo" id="q<?= $q['id'] ?>">
                    <span class="questao-num"><?= $indice + 1 ?></span>
                    <span><?= fm($q['pergunta']) ?></span>
                </h3>

                <?php foreach (['A', 'B', 'C', 'D', 'E'] as $letra): ?>
                    <?php if (!empty($q['alternativa' . $letra])): ?>
                        <label class="opcao">
                            <input type="radio" name="resposta[<?= $q['id'] ?>]" value="<?= $letra ?>">
                            <span class="opcao-letra"><?= $letra ?></span>
                            <span><?= fm($q['alternativa' . $letra]) ?></span>
                        </label>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primario btn-grande">Finalizar e enviar prova</button>
        </div>
    </form>

<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
