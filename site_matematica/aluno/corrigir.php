<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirAluno();

$raiz = '../';


if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['prova'])) {
    header('Location: prova1.php');
    exit;
}

$respostas = $_POST['resposta'] ?? [];
$acertos = 0;
$resultados = [];


foreach ($_SESSION['prova'] as $idQuestao) {
    $stmt = $conexao->prepare("SELECT * FROM questoes WHERE id = ?");
    $stmt->execute([$idQuestao]);
    $questao = $stmt->fetch();

    if (!$questao) {
        continue;
    }

    $marcada = $respostas[$idQuestao] ?? '';

    if ($marcada === $questao['resposta_correta']) {
        $acertos++;
    }

    $resultados[] = [
        'pergunta' => $questao['pergunta'],
        'marcada'  => $marcada,
        'correta'  => $questao['resposta_correta'],
    ];
}

$total = count($resultados);
$erros = $total - $acertos;
$nota  = $total > 0 ? $acertos * 10 / $total : 0;


unset($_SESSION['prova']);

require_once '../includes/header.php';
?>

<h1>Resultado</h1>

<div class="resumo">
    <div class="resumo-item">
        <span class="resumo-valor"><?= $acertos ?></span>
        <span class="resumo-rotulo">Acertos</span>
    </div>
    <div class="resumo-item">
        <span class="resumo-valor"><?= $erros ?></span>
        <span class="resumo-rotulo">Erros (inclui questões em branco)</span>
    </div>
    <div class="resumo-item resumo-item-destaque">
        <span class="resumo-valor"><?= number_format($nota, 1, ',', '') ?></span>
        <span class="resumo-rotulo">Nota de 0 a 10</span>
    </div>
</div>

<h2 class="titulo-secao">Gabarito</h2>

<div class="tabela-wrap">
    <table>
        <tr><th>#</th><th>Questão</th><th>Sua resposta</th><th>Resposta correta</th></tr>
        <?php foreach ($resultados as $indice => $r): ?>
            <?php $acertou = $r['marcada'] === $r['correta']; ?>
            <tr>
                <td><?= $indice + 1 ?></td>
                <td><?= fm($r['pergunta']) ?></td>
                <td class="<?= $acertou ? 'certa' : 'errada' ?>">
                    <?= $acertou ? '&#10003;' : '&#10007;' ?>
                    <?= $r['marcada'] !== '' ? htmlspecialchars($r['marcada']) : 'em branco' ?>
                </td>
                <td><?= htmlspecialchars($r['correta']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="acoes-fim">
    <a href="prova1.php" class="btn btn-primario">Fazer nova prova</a>
    <a href="../index.php#aulas" class="btn">Voltar às aulas</a>
</div>

<?php require_once '../includes/footer.php'; ?>
