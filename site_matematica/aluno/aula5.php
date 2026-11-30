<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirAluno();

$raiz = '../';
$concluidas = aulasConcluidas($conexao);

if ($concluidas < 4) {
    header('Location: aula' . ($concluidas + 1) . '.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($concluidas == 4) {
        $stmt = $conexao->prepare("UPDATE usuarios SET aulas_concluidas = 5 WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
    }
    header('Location: prova1.php');
    exit;
}

require_once '../includes/header.php';
?>

<a href="../index.php#aulas" class="link-voltar">Todas as aulas</a>

<div class="aula-layout">
    <article>
        <h1>Aula 5: Sistemas lineares e regra de Cramer</h1>

        <div class="aula-texto">
            <p>Os determinantes e as matrizes permitem resolver sistemas de equações lineares de forma organizada. Esta é a última aula do curso: vamos ligar tudo o que foi estudado.</p>

            <h2>Sistemas lineares e forma matricial</h2>

            <p>Um <strong>sistema linear</strong> é um conjunto de equações do primeiro grau com as mesmas incógnitas. Um sistema de 2 equações e 2 incógnitas, por exemplo:</p>

            <div class="formula"><i>a</i><sub>1</sub><i>x</i> + <i>b</i><sub>1</sub><i>y</i> = <i>c</i><sub>1</sub><br><i>a</i><sub>2</sub><i>x</i> + <i>b</i><sub>2</sub><i>y</i> = <i>c</i><sub>2</sub></div>

            <p>pode ser escrito como uma equação entre matrizes:</p>

            <div class="formula"><?= M('a<sub>1</sub> b<sub>1</sub> ; a<sub>2</sub> b<sub>2</sub>') ?> &middot; <?= M('x ; y') ?> = <?= M('c<sub>1</sub> ; c<sub>2</sub>') ?> &nbsp;&nbsp; ou &nbsp;&nbsp; <i>A</i>&middot;<i>X</i> = <i>B</i></div>

            <p>Nessa forma, <i>A</i> é a <strong>matriz dos coeficientes</strong>, <i>X</i> é a <strong>matriz das incógnitas</strong> e <i>B</i> é a <strong>matriz dos termos independentes</strong>. Conferir: ao multiplicar <i>A</i> por <i>X</i>, cada linha dá uma das equações.</p>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>O sistema 2<i>x</i> + <i>y</i> = 8 e <i>x</i> &minus; <i>y</i> = 1 fica <?= M('2 1 ; 1 −1') ?> &middot; <?= M('x ; y') ?> = <?= M('8 ; 1') ?>.</p>
            </div>

            <h2>Classificação de um sistema</h2>

            <ul>
                <li><strong>Possível e determinado (SPD):</strong> tem uma única solução.</li>
                <li><strong>Possível e indeterminado (SPI):</strong> tem infinitas soluções.</li>
                <li><strong>Impossível (SI):</strong> não tem solução.</li>
            </ul>

            <h2>Regra de Cramer</h2>

            <p>Considere um sistema linear com o mesmo número de equações e de incógnitas. Seja <strong>D</strong> o determinante da matriz dos coeficientes. Para cada incógnita, definimos <strong>D</strong><sub><i>x</i></sub>, <strong>D</strong><sub><i>y</i></sub>, <strong>D</strong><sub><i>z</i></sub>&hellip; como o determinante obtido ao <strong>trocar a coluna dessa incógnita pela coluna dos termos independentes</strong>.</p>

            <div class="destaque">
                <span class="destaque-titulo">Regra de Cramer</span>
                Se <i>D</i> &ne; 0, o sistema é possível e determinado, e sua única solução é dada por
                <div class="formula"><i>x</i> = <span class="frac"><span><i>D</i><sub><i>x</i></sub></span><span><i>D</i></span></span> &nbsp;&nbsp; <i>y</i> = <span class="frac"><span><i>D</i><sub><i>y</i></sub></span><span><i>D</i></span></span> &nbsp;&nbsp; <i>z</i> = <span class="frac"><span><i>D</i><sub><i>z</i></sub></span><span><i>D</i></span></span> &nbsp;&hellip;</div>
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo 1 (2 &times; 2)</span>
                <p>Resolva o sistema <i>x</i> + 2<i>y</i> = 7 e 3<i>x</i> &minus; <i>y</i> = 7.</p>
                <p><i>D</i> = <?= D('1 2 ; 3 −1') ?> = &minus;1 &minus; 6 = &minus;7</p>
                <p><i>D</i><sub><i>x</i></sub> = <?= D('7 2 ; 7 −1') ?> = &minus;7 &minus; 14 = &minus;21 &nbsp;&nbsp;&nbsp; <i>D</i><sub><i>y</i></sub> = <?= D('1 7 ; 3 7') ?> = 7 &minus; 21 = &minus;14</p>
                <p><i>x</i> = &minus;21 / &minus;7 = 3 &nbsp;&nbsp; e &nbsp;&nbsp; <i>y</i> = &minus;14 / &minus;7 = 2. Solução: (3, 2).</p>
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo 2 (3 &times; 3)</span>
                <p>Resolva: <i>x</i> + <i>y</i> + <i>z</i> = 6, 2<i>x</i> &minus; <i>y</i> + <i>z</i> = 3 e <i>x</i> + 2<i>y</i> &minus; <i>z</i> = 2.</p>
                <p><i>D</i> = <?= D('1 1 1 ; 2 −1 1 ; 1 2 −1') ?> = 7 &nbsp;(pela regra de Sarrus)</p>
                <p><i>D</i><sub><i>x</i></sub> = <?= D('6 1 1 ; 3 −1 1 ; 2 2 −1') ?> = 7 &nbsp;&nbsp; <i>D</i><sub><i>y</i></sub> = <?= D('1 6 1 ; 2 3 1 ; 1 2 −1') ?> = 14 &nbsp;&nbsp; <i>D</i><sub><i>z</i></sub> = <?= D('1 1 6 ; 2 −1 3 ; 1 2 2') ?> = 21</p>
                <p><i>x</i> = 7/7 = 1, &nbsp; <i>y</i> = 14/7 = 2, &nbsp; <i>z</i> = 21/7 = 3. Solução: (1, 2, 3).</p>
            </div>

            <h2>E quando D = 0?</h2>

            <p>Se <i>D</i> = 0, a regra de Cramer não pode ser usada para encontrar a solução, e o sistema <strong>não é possível e determinado</strong>:</p>
            <ul>
                <li>se <i>D</i> = 0 e <strong>algum</strong> determinante <i>D</i><sub><i>x</i></sub>, <i>D</i><sub><i>y</i></sub>, &hellip; for diferente de zero, o sistema é <strong>impossível</strong>;</li>
                <li>se <i>D</i> = 0 e todos eles forem zero, o resultado não é conclusivo: o sistema pode ser indeterminado ou impossível, e é preciso analisá-lo por outro caminho (por exemplo, por escalonamento).</li>
            </ul>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>No sistema <i>x</i> + 2<i>y</i> = 3 e 2<i>x</i> + 4<i>y</i> = 7: <i>D</i> = <?= D('1 2 ; 2 4') ?> = 0 e <i>D</i><sub><i>x</i></sub> = <?= D('3 2 ; 7 4') ?> = &minus;2 &ne; 0. Logo, o sistema é impossível.</p>
            </div>

            <h2>Relação com a matriz inversa</h2>

            <p>Se <i>D</i> &ne; 0, a matriz <i>A</i> dos coeficientes é invertível e o sistema <i>A</i>&middot;<i>X</i> = <i>B</i> também pode ser resolvido por <i>X</i> = <i>A</i><sup>&minus;1</sup>&middot;<i>B</i>. Os dois métodos dão a mesma resposta: a condição <i>D</i> &ne; 0 é a mesma que garante a existência da inversa.</p>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Para quais valores de <i>m</i> o sistema 2<i>x</i> + <i>y</i> = 1 e <i>mx</i> + 3<i>y</i> = 2 é possível e determinado?</p>
                <p><i>D</i> = <?= D('2 1 ; m 3') ?> = 6 &minus; <i>m</i>. Precisamos de <i>D</i> &ne; 0, isto é, <i>m</i> &ne; 6.</p>
            </div>

            <h2>Resumo do curso</h2>
            <ul>
                <li>Matriz <i>m</i> &times; <i>n</i>; tipos; igualdade.</li>
                <li>Operações: soma, produto por número, produto de matrizes (linha &times; coluna), transposta.</li>
                <li>Determinante: ordem 2 (<i>ad</i> &minus; <i>bc</i>), ordem 3 (Sarrus), propriedades e Binet.</li>
                <li>Inversa: <i>A</i>&middot;<i>A</i><sup>&minus;1</sup> = <i>I</i>, existe se det <i>A</i> &ne; 0.</li>
                <li>Cramer: <i>x</i> = <i>D</i><sub><i>x</i></sub> / <i>D</i>, com <i>D</i> &ne; 0.</li>
            </ul>
        </div>

        <div class="acoes-fim">
            <?php if ($concluidas >= 5): ?>
                <span class="badge badge-ok">Aula concluída</span>
                <a href="prova1.php" class="btn btn-primario">Fazer o simulado</a>
            <?php else: ?>
                <form method="POST" action="aula5.php">
                    <button type="submit" class="btn btn-primario">Finalizar aula</button>
                </form>
            <?php endif; ?>
        </div>
    </article>

    <?php $aulaAtual = 5; include '../includes/menu_aulas.php'; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
