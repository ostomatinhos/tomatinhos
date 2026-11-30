<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirAluno();

$raiz = '../';
$concluidas = aulasConcluidas($conexao);

if ($concluidas < 3) {
    header('Location: aula' . ($concluidas + 1) . '.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($concluidas == 3) {
        $stmt = $conexao->prepare("UPDATE usuarios SET aulas_concluidas = 4 WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
    }
    header('Location: aula5.php');
    exit;
}

require_once '../includes/header.php';
?>

<a href="../index.php#aulas" class="link-voltar">Todas as aulas</a>

<div class="aula-layout">
    <article>
        <h1>Aula 4: Matriz inversa</h1>

        <div class="aula-texto">
            <p>Na aritmética, o inverso de 5 é 1/5, pois 5 &middot; 1/5 = 1. Com matrizes, o papel do número 1 é feito pela matriz identidade, e isso leva ao conceito de matriz inversa.</p>

            <div class="destaque">
                <span class="destaque-titulo">Definição</span>
                Seja <i>A</i> uma matriz quadrada de ordem <i>n</i>. Dizemos que <i>A</i> é <strong>invertível</strong> se existe uma matriz <i>B</i>, também de ordem <i>n</i>, tal que
                <div class="formula"><i>A</i>&middot;<i>B</i> = <i>B</i>&middot;<i>A</i> = <i>I</i><sub><i>n</i></sub></div>
                A matriz <i>B</i> é chamada de <strong>inversa</strong> de <i>A</i> e indicada por <i>A</i><sup>&minus;1</sup>.
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>A matriz <i>A</i> = <?= M('2 1 ; 5 3') ?> tem como inversa <i>A</i><sup>&minus;1</sup> = <?= M('3 −1 ; −5 2') ?>, pois</p>
                <div class="formula"><?= M('2 1 ; 5 3') ?> &middot; <?= M('3 −1 ; −5 2') ?> = <?= M('1 0 ; 0 1') ?></div>
            </div>

            <h2>Quando existe a inversa?</h2>

            <div class="destaque">
                <span class="destaque-titulo">Condição de existência</span>
                Uma matriz quadrada <i>A</i> é invertível se, e somente se, <strong>det <i>A</i> &ne; 0</strong>. Se det <i>A</i> = 0, a matriz é chamada de <strong>singular</strong> e não possui inversa.
            </div>

            <p>Exemplo: <?= M('2 4 ; 1 2') ?> tem determinante 2&middot;2 &minus; 4&middot;1 = 0, portanto não é invertível.</p>

            <h2>Inversa de uma matriz de ordem 2</h2>

            <p>Para <i>A</i> = <?= M('a b ; c d') ?> com det <i>A</i> = <i>ad</i> &minus; <i>bc</i> &ne; 0, a inversa é:</p>

            <div class="formula"><i>A</i><sup>&minus;1</sup> = <span class="frac"><span>1</span><span>det <i>A</i></span></span> &middot; <?= M('d −b ; −c a') ?></div>

            <p>Em palavras: <strong>troque de lugar</strong> os elementos da diagonal principal, <strong>troque o sinal</strong> dos elementos da diagonal secundária e <strong>divida tudo pelo determinante</strong>.</p>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Calcule a inversa de <i>A</i> = <?= M('1 2 ; 3 4') ?>.</p>
                <p>det <i>A</i> = 1&middot;4 &minus; 2&middot;3 = &minus;2 &ne; 0, então a inversa existe:</p>
                <div class="formula"><i>A</i><sup>&minus;1</sup> = <span class="frac"><span>1</span><span>&minus;2</span></span> &middot; <?= M('4 −2 ; −3 1') ?> = <?= M('−2 1 ; 3/2 −1/2') ?></div>
                <p>Verificação: 1&middot;(&minus;2) + 2&middot;(3/2) = 1 e 1&middot;1 + 2&middot;(&minus;1/2) = 0, como esperado para a primeira linha da identidade.</p>
            </div>

            <p>Para matrizes de ordem 3 ou maior, a inversa é obtida por métodos mais longos (matriz adjunta, com cofatores, ou escalonamento). Neste curso, trabalharemos principalmente com a ordem 2.</p>

            <h2>Propriedades</h2>

            <p>Sendo <i>A</i> e <i>B</i> matrizes invertíveis de mesma ordem:</p>
            <ul>
                <li>(<i>A</i><sup>&minus;1</sup>)<sup>&minus;1</sup> = <i>A</i></li>
                <li>(<i>A</i>&middot;<i>B</i>)<sup>&minus;1</sup> = <i>B</i><sup>&minus;1</sup>&middot;<i>A</i><sup>&minus;1</sup> (a ordem se inverte)</li>
                <li>(<i>A</i><sup><i>t</i></sup>)<sup>&minus;1</sup> = (<i>A</i><sup>&minus;1</sup>)<sup><i>t</i></sup></li>
                <li>det <i>A</i><sup>&minus;1</sup> = <span class="frac"><span>1</span><span>det <i>A</i></span></span>, pois, pelo teorema de Binet, det <i>A</i> &middot; det <i>A</i><sup>&minus;1</sup> = det <i>I</i> = 1.</li>
            </ul>

            <h2>Equações matriciais</h2>

            <p>A inversa permite resolver equações como <i>A</i>&middot;<i>X</i> = <i>B</i>. Multiplicando os dois lados, <strong>pela esquerda</strong>, por <i>A</i><sup>&minus;1</sup>, obtemos <i>X</i> = <i>A</i><sup>&minus;1</sup>&middot;<i>B</i>.</p>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Resolva <i>A</i>&middot;<i>X</i> = <i>B</i>, com <i>A</i> = <?= M('2 1 ; 5 3') ?> e <i>B</i> = <?= M('1 0 ; 0 2') ?>.</p>
                <p>Como <i>A</i><sup>&minus;1</sup> = <?= M('3 −1 ; −5 2') ?>:</p>
                <div class="formula"><i>X</i> = <i>A</i><sup>&minus;1</sup>&middot;<i>B</i> = <?= M('3 −1 ; −5 2') ?> &middot; <?= M('1 0 ; 0 2') ?> = <?= M('3 −2 ; −5 4') ?></div>
            </div>

            <div class="destaque">
                <span class="destaque-titulo">Atenção</span>
                Como o produto de matrizes não é comutativo, <i>A</i>&middot;<i>X</i> = <i>B</i> leva a <i>X</i> = <i>A</i><sup>&minus;1</sup>&middot;<i>B</i>, e <strong>não</strong> a <i>B</i>&middot;<i>A</i><sup>&minus;1</sup>. Já <i>X</i>&middot;<i>A</i> = <i>B</i> leva a <i>X</i> = <i>B</i>&middot;<i>A</i><sup>&minus;1</sup>.
            </div>
        </div>

        <div class="acoes-fim">
            <?php if ($concluidas >= 4): ?>
                <span class="badge badge-ok">Aula concluída</span>
                <a href="aula5.php" class="btn btn-primario">Ir para a Aula 5</a>
            <?php else: ?>
                <form method="POST" action="aula4.php">
                    <button type="submit" class="btn btn-primario">Finalizar aula</button>
                </form>
            <?php endif; ?>
        </div>
    </article>

    <?php $aulaAtual = 4; include '../includes/menu_aulas.php'; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
