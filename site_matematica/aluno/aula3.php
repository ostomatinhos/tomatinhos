<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirAluno();

$raiz = '../';
$concluidas = aulasConcluidas($conexao);

if ($concluidas < 2) {
    header('Location: aula' . ($concluidas + 1) . '.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($concluidas == 2) {
        $stmt = $conexao->prepare("UPDATE usuarios SET aulas_concluidas = 3 WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
    }
    header('Location: aula4.php');
    exit;
}

require_once '../includes/header.php';
?>

<a href="../index.php#aulas" class="link-voltar">Todas as aulas</a>

<div class="aula-layout">
    <article>
        <h1>Aula 3: Determinantes</h1>

        <div class="aula-texto">
            <p>A cada matriz <strong>quadrada</strong> associamos um número chamado <strong>determinante</strong>. Ele é indicado por det <i>A</i> ou por barras verticais em torno da matriz, e será essencial para estudar a matriz inversa e resolver sistemas.</p>

            <h2>Determinante de ordem 1 e de ordem 2</h2>

            <p>Se <i>A</i> = [<i>a</i>] tem ordem 1, então det <i>A</i> = <i>a</i>.</p>

            <div class="destaque">
                <span class="destaque-titulo">Determinante de ordem 2</span>
                O determinante de uma matriz de ordem 2 é o produto dos elementos da diagonal principal menos o produto dos elementos da diagonal secundária.
                <div class="formula"><?= D('a b ; c d') ?> = <i>a</i>&middot;<i>d</i> &minus; <i>b</i>&middot;<i>c</i></div>
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <div class="formula"><?= D('3 −2 ; 4 5') ?> = 3&middot;5 &minus; (&minus;2)&middot;4 = 15 + 8 = 23</div>
            </div>

            <h2>Determinante de ordem 3: regra de Sarrus</h2>

            <p>Para matrizes de ordem 3, usamos a <strong>regra de Sarrus</strong>:</p>
            <ol>
                <li>repita, à direita da matriz, as duas primeiras colunas;</li>
                <li>multiplique os elementos de cada uma das três diagonais que descem da esquerda para a direita (paralelas à diagonal principal) e some os resultados;</li>
                <li>multiplique os elementos de cada uma das três diagonais que descem da direita para a esquerda (paralelas à diagonal secundária) e some os resultados;</li>
                <li>subtraia: (soma do passo 2) &minus; (soma do passo 3).</li>
            </ol>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Calcule o determinante de <i>M</i> = <?= M('2 1 3 ; 0 −1 4 ; 1 2 1') ?>.</p>
                <p>Repetindo as duas primeiras colunas (em tom mais claro):</p>
                <div class="formula"><?= M('2 1 3 ~2 ~1 ; 0 −1 4 ~0 ~−1 ; 1 2 1 ~1 ~2') ?></div>
                <p>Diagonais da esquerda para a direita: 2&middot;(&minus;1)&middot;1 + 1&middot;4&middot;1 + 3&middot;0&middot;2 = &minus;2 + 4 + 0 = 2.</p>
                <p>Diagonais da direita para a esquerda: 3&middot;(&minus;1)&middot;1 + 2&middot;4&middot;2 + 1&middot;0&middot;1 = &minus;3 + 16 + 0 = 13.</p>
                <p>Portanto, det <i>M</i> = 2 &minus; 13 = <strong>&minus;11</strong>.</p>
            </div>

            <h2>Propriedades dos determinantes</h2>

            <p>Seja <i>A</i> uma matriz quadrada de ordem <i>n</i>. Valem as propriedades:</p>
            <ol>
                <li>det <i>A</i><sup><i>t</i></sup> = det <i>A</i> (a transposta tem o mesmo determinante).</li>
                <li>Se uma fila (linha ou coluna) é formada só por zeros, det <i>A</i> = 0.</li>
                <li>Se duas filas paralelas são iguais ou proporcionais, det <i>A</i> = 0. Exemplo: <?= D('3 6 ; 1 2') ?> = 6 &minus; 6 = 0.</li>
                <li>Trocando de posição duas filas paralelas, o determinante muda de sinal (é multiplicado por &minus;1).</li>
                <li>Multiplicando uma fila por um número <i>k</i>, o determinante fica multiplicado por <i>k</i>. Como consequência, det (<i>k</i>&middot;<i>A</i>) = <i>k</i><sup><i>n</i></sup>&middot;det <i>A</i>.</li>
                <li>Em uma matriz triangular ou diagonal, o determinante é o produto dos elementos da diagonal principal. Em particular, det <i>I</i> = 1.</li>
            </ol>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Se <i>A</i> é de ordem 2 e det <i>A</i> = 7, então det (3<i>A</i>) = 3<sup>2</sup>&middot;7 = 63.</p>
            </div>

            <div class="destaque">
                <span class="destaque-titulo">Teorema de Binet</span>
                Se <i>A</i> e <i>B</i> são matrizes quadradas de mesma ordem, então o determinante do produto é o produto dos determinantes:
                <div class="formula">det (<i>A</i>&middot;<i>B</i>) = det <i>A</i> &middot; det <i>B</i></div>
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Para <i>A</i> = <?= M('1 2 ; 3 4') ?> e <i>B</i> = <?= M('0 1 ; −1 2') ?>: det <i>A</i> = &minus;2 e det <i>B</i> = 1. Logo, det (<i>A</i>&middot;<i>B</i>) = (&minus;2)&middot;1 = &minus;2. De fato, <i>A</i>&middot;<i>B</i> = <?= M('−2 5 ; −4 11') ?>, cujo determinante é (&minus;2)&middot;11 &minus; 5&middot;(&minus;4) = &minus;22 + 20 = &minus;2.</p>
            </div>
        </div>

        <div class="acoes-fim">
            <?php if ($concluidas >= 3): ?>
                <span class="badge badge-ok">Aula concluída</span>
                <a href="aula4.php" class="btn btn-primario">Ir para a Aula 4</a>
            <?php else: ?>
                <form method="POST" action="aula3.php">
                    <button type="submit" class="btn btn-primario">Finalizar aula</button>
                </form>
            <?php endif; ?>
        </div>
    </article>

    <?php $aulaAtual = 3; include '../includes/menu_aulas.php'; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
