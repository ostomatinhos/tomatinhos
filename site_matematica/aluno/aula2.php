<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirAluno();

$raiz = '../';
$concluidas = aulasConcluidas($conexao);

if ($concluidas < 1) {
    header('Location: aula' . ($concluidas + 1) . '.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($concluidas == 1) {
        $stmt = $conexao->prepare("UPDATE usuarios SET aulas_concluidas = 2 WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
    }
    header('Location: aula3.php');
    exit;
}

require_once '../includes/header.php';
?>

<a href="../index.php#aulas" class="link-voltar">Todas as aulas</a>

<div class="aula-layout">
    <article>
        <h1>Aula 2: Operações com matrizes</h1>

        <div class="aula-texto">
            <p>Assim como fazemos contas com números, podemos operar com matrizes. Nesta aula veremos adição, subtração, multiplicação por um número, multiplicação entre matrizes e a matriz transposta.</p>

            <h2>Adição e subtração</h2>

            <div class="destaque">
                <span class="destaque-titulo">Definição</span>
                Dadas duas matrizes <i>A</i> e <i>B</i> <strong>de mesma ordem</strong>, a soma <i>A</i> + <i>B</i> é a matriz obtida somando-se os elementos correspondentes: (<i>A</i> + <i>B</i>)<sub><i>ij</i></sub> = <i>a</i><sub><i>ij</i></sub> + <i>b</i><sub><i>ij</i></sub>. A subtração é feita da mesma forma, elemento a elemento.
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Sendo <i>A</i> = <?= M('2 1 ; 0 3') ?> e <i>B</i> = <?= M('1 4 ; 5 −2') ?>:</p>
                <div class="formula"><i>A</i> + <i>B</i> = <?= M('3 5 ; 5 1') ?> &nbsp;&nbsp; e &nbsp;&nbsp; <i>A</i> &minus; <i>B</i> = <?= M('1 −3 ; −5 5') ?></div>
            </div>

            <p>A <strong>matriz oposta</strong> de <i>A</i>, indicada por &minus;<i>A</i>, é obtida trocando-se o sinal de todos os elementos de <i>A</i>. Assim, <i>A</i> &minus; <i>B</i> = <i>A</i> + (&minus;<i>B</i>).</p>

            <p><strong>Propriedades</strong> (para matrizes de mesma ordem):</p>
            <ul>
                <li>Comutativa: <i>A</i> + <i>B</i> = <i>B</i> + <i>A</i></li>
                <li>Associativa: (<i>A</i> + <i>B</i>) + <i>C</i> = <i>A</i> + (<i>B</i> + <i>C</i>)</li>
                <li>Elemento neutro: <i>A</i> + <i>O</i> = <i>A</i>, em que <i>O</i> é a matriz nula</li>
                <li>Elemento oposto: <i>A</i> + (&minus;<i>A</i>) = <i>O</i></li>
            </ul>

            <h2>Multiplicação de um número por uma matriz</h2>

            <div class="destaque">
                <span class="destaque-titulo">Definição</span>
                Dado um número real <i>k</i> e uma matriz <i>A</i>, o produto <i>k</i>&middot;<i>A</i> é a matriz obtida multiplicando-se <strong>todos</strong> os elementos de <i>A</i> por <i>k</i>.
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <div class="formula">3 &middot; <?= M('1 −2 ; 0 4') ?> = <?= M('3 −6 ; 0 12') ?></div>
            </div>

            <h2>Matriz transposta</h2>

            <div class="destaque">
                <span class="destaque-titulo">Definição</span>
                A <strong>transposta</strong> de uma matriz <i>A</i> de ordem <i>m</i> &times; <i>n</i> é a matriz <i>A</i><sup><i>t</i></sup> de ordem <i>n</i> &times; <i>m</i> cujas linhas são as colunas de <i>A</i> (na mesma ordem). Ou seja, (<i>A</i><sup><i>t</i></sup>)<sub><i>ij</i></sub> = <i>a</i><sub><i>ji</i></sub>.
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <div class="formula"><i>A</i> = <?= M('1 2 3 ; 4 5 6') ?> &nbsp;&nbsp;&rArr;&nbsp;&nbsp; <i>A</i><sup><i>t</i></sup> = <?= M('1 4 ; 2 5 ; 3 6') ?></div>
            </div>

            <p><strong>Propriedades:</strong> (<i>A</i><sup><i>t</i></sup>)<sup><i>t</i></sup> = <i>A</i>; (<i>A</i> + <i>B</i>)<sup><i>t</i></sup> = <i>A</i><sup><i>t</i></sup> + <i>B</i><sup><i>t</i></sup>; (<i>k</i>&middot;<i>A</i>)<sup><i>t</i></sup> = <i>k</i>&middot;<i>A</i><sup><i>t</i></sup>; (<i>A</i>&middot;<i>B</i>)<sup><i>t</i></sup> = <i>B</i><sup><i>t</i></sup>&middot;<i>A</i><sup><i>t</i></sup> (note que a ordem se inverte).</p>

            <p>Uma matriz quadrada é <strong>simétrica</strong> quando <i>A</i><sup><i>t</i></sup> = <i>A</i>, isto é, quando <i>a</i><sub><i>ij</i></sub> = <i>a</i><sub><i>ji</i></sub>. Exemplo: <?= M('1 2 3 ; 2 4 5 ; 3 5 6') ?>.</p>

            <h2>Multiplicação de matrizes</h2>

            <p>A multiplicação de matrizes não é feita elemento a elemento. Cada elemento do produto resulta de uma &ldquo;linha vezes coluna&rdquo;.</p>

            <div class="destaque">
                <span class="destaque-titulo">Condição de existência</span>
                O produto <i>A</i>&middot;<i>B</i> só existe se o número de <strong>colunas de <i>A</i></strong> for igual ao número de <strong>linhas de <i>B</i></strong>. Se <i>A</i> é <i>m</i> &times; <i>n</i> e <i>B</i> é <i>n</i> &times; <i>p</i>, então <i>A</i>&middot;<i>B</i> é uma matriz de ordem <i>m</i> &times; <i>p</i>.
            </div>

            <div class="destaque">
                <span class="destaque-titulo">Como calcular</span>
                O elemento <i>c</i><sub><i>ij</i></sub> do produto <i>C</i> = <i>A</i>&middot;<i>B</i> é obtido multiplicando-se cada elemento da linha <i>i</i> de <i>A</i> pelo elemento correspondente da coluna <i>j</i> de <i>B</i> e somando-se os resultados:
                <div class="formula"><i>c</i><sub><i>ij</i></sub> = <i>a</i><sub><i>i</i>1</sub>&middot;<i>b</i><sub>1<i>j</i></sub> + <i>a</i><sub><i>i</i>2</sub>&middot;<i>b</i><sub>2<i>j</i></sub> + &hellip; + <i>a</i><sub><i>in</i></sub>&middot;<i>b</i><sub><i>nj</i></sub></div>
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo 1</span>
                <p>Calcule <i>A</i>&middot;<i>B</i> e <i>B</i>&middot;<i>A</i>, sendo <i>A</i> = <?= M('1 2 ; 3 4') ?> e <i>B</i> = <?= M('0 1 ; −1 2') ?>.</p>
                <p><i>c</i><sub>11</sub> = 1&middot;0 + 2&middot;(&minus;1) = &minus;2 &nbsp;|&nbsp; <i>c</i><sub>12</sub> = 1&middot;1 + 2&middot;2 = 5<br>
                   <i>c</i><sub>21</sub> = 3&middot;0 + 4&middot;(&minus;1) = &minus;4 &nbsp;|&nbsp; <i>c</i><sub>22</sub> = 3&middot;1 + 4&middot;2 = 11</p>
                <div class="formula"><i>A</i>&middot;<i>B</i> = <?= M('−2 5 ; −4 11') ?> &nbsp;&nbsp; e &nbsp;&nbsp; <i>B</i>&middot;<i>A</i> = <?= M('3 4 ; 5 6') ?></div>
                <p>Repare que <i>A</i>&middot;<i>B</i> &ne; <i>B</i>&middot;<i>A</i>.</p>
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo 2</span>
                <p><i>A</i> = <?= M('1 0 2 ; −1 3 1') ?> (2 &times; 3) e <i>B</i> = <?= M('3 1 ; 2 1 ; 1 0') ?> (3 &times; 2). O produto existe e é de ordem 2 &times; 2:</p>
                <div class="formula"><i>A</i>&middot;<i>B</i> = <?= M('1·3+0·2+2·1 1·1+0·1+2·0 ; −1·3+3·2+1·1 −1·1+3·1+1·0') ?> = <?= M('5 1 ; 4 2') ?></div>
            </div>

            <div class="destaque">
                <span class="destaque-titulo">Cuidado</span>
                A multiplicação de matrizes <strong>não é comutativa</strong>: em geral, <i>A</i>&middot;<i>B</i> &ne; <i>B</i>&middot;<i>A</i>. Quando <i>A</i>&middot;<i>B</i> = <i>B</i>&middot;<i>A</i>, dizemos que as matrizes <strong>comutam</strong>. Além disso, <i>A</i>&middot;<i>B</i> = <i>O</i> não implica que <i>A</i> = <i>O</i> ou <i>B</i> = <i>O</i>.
            </div>

            <p><strong>Propriedades</strong> (quando os produtos existem):</p>
            <ul>
                <li>Associativa: (<i>A</i>&middot;<i>B</i>)&middot;<i>C</i> = <i>A</i>&middot;(<i>B</i>&middot;<i>C</i>)</li>
                <li>Distributiva: <i>A</i>&middot;(<i>B</i> + <i>C</i>) = <i>A</i>&middot;<i>B</i> + <i>A</i>&middot;<i>C</i> e (<i>A</i> + <i>B</i>)&middot;<i>C</i> = <i>A</i>&middot;<i>C</i> + <i>B</i>&middot;<i>C</i></li>
                <li>Elemento neutro: <i>A</i>&middot;<i>I</i> = <i>I</i>&middot;<i>A</i> = <i>A</i> (para <i>A</i> quadrada e <i>I</i> de mesma ordem)</li>
                <li>(<i>k</i>&middot;<i>A</i>)&middot;<i>B</i> = <i>A</i>&middot;(<i>k</i>&middot;<i>B</i>) = <i>k</i>&middot;(<i>A</i>&middot;<i>B</i>)</li>
            </ul>

            <p>Para uma matriz quadrada, a <strong>potência</strong> <i>A</i><sup>2</sup> significa <i>A</i>&middot;<i>A</i>, <i>A</i><sup>3</sup> = <i>A</i>&middot;<i>A</i>&middot;<i>A</i>, e assim por diante.</p>
        </div>

        <div class="acoes-fim">
            <?php if ($concluidas >= 2): ?>
                <span class="badge badge-ok">Aula concluída</span>
                <a href="aula3.php" class="btn btn-primario">Ir para a Aula 3</a>
            <?php else: ?>
                <form method="POST" action="aula2.php">
                    <button type="submit" class="btn btn-primario">Finalizar aula</button>
                </form>
            <?php endif; ?>
        </div>
    </article>

    <?php $aulaAtual = 2; include '../includes/menu_aulas.php'; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
