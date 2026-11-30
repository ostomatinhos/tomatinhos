<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirAluno();

$raiz = '../';
$concluidas = aulasConcluidas($conexao);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($concluidas == 0) {
        $stmt = $conexao->prepare("UPDATE usuarios SET aulas_concluidas = 1 WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
    }
    header('Location: aula2.php');
    exit;
}

require_once '../includes/header.php';
?>

<a href="../index.php#aulas" class="link-voltar">Todas as aulas</a>

<div class="aula-layout">
    <article>
        <h1>Aula 1: Conceitos e tipos de matrizes</h1>

        <div class="aula-texto">
            <p>Muitas informações do dia a dia são organizadas em tabelas: as notas de uma turma, o estoque de uma loja, a tabela de um campeonato. Em matemática, uma tabela de números organizada em linhas e colunas chama-se <strong>matriz</strong>.</p>

            <p>Por exemplo, uma loja anotou quantas camisetas P, M e G vendeu em duas filiais:</p>

            <div class="formula"><?= M('10 15 8 ; 12 9 14') ?></div>

            <p>A primeira linha traz os dados da filial 1 e a segunda, os da filial 2. Cada coluna corresponde a um tamanho (P, M, G).</p>

            <div class="destaque">
                <span class="destaque-titulo">Definição</span>
                Sejam <i>m</i> e <i>n</i> números naturais não nulos. Chama-se <strong>matriz do tipo <i>m</i> &times; <i>n</i></strong> (lê-se &ldquo;m por n&rdquo;) toda tabela de <i>m</i>&middot;<i>n</i> números reais dispostos em <i>m</i> linhas e <i>n</i> colunas. Esses números são os <strong>elementos</strong> da matriz.
            </div>

            <p>O tipo <i>m</i> &times; <i>n</i> também é chamado de <strong>ordem</strong> da matriz. No exemplo acima, a matriz é de ordem 2 &times; 3.</p>

            <h2>Representação</h2>

            <p>As matrizes são nomeadas com letras maiúsculas (<i>A</i>, <i>B</i>, <i>C</i>&hellip;) e seus elementos, com a mesma letra minúscula acompanhada de dois índices: <i>a</i><sub><i>ij</i></sub> é o elemento que está na linha <i>i</i> e na coluna <i>j</i>.</p>

            <div class="formula"><i>A</i> = <?= M('a<sub>11</sub> a<sub>12</sub> a<sub>13</sub> ; a<sub>21</sub> a<sub>22</sub> a<sub>23</sub>') ?> &nbsp; ou &nbsp; <i>A</i> = (<i>a</i><sub><i>ij</i></sub>)<sub>2&times;3</sub></div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Na matriz <i>A</i> = <?= M('3 −1 0 ; 5 2 7') ?>, temos:</p>
                <ul>
                    <li>ordem 2 &times; 3 (2 linhas e 3 colunas);</li>
                    <li><i>a</i><sub>12</sub> = &minus;1 (linha 1, coluna 2);</li>
                    <li><i>a</i><sub>21</sub> = 5 (linha 2, coluna 1);</li>
                    <li><i>a</i><sub>23</sub> = 7 (linha 2, coluna 3).</li>
                </ul>
            </div>

            <h2>Lei de formação</h2>

            <p>Às vezes uma matriz é dada por uma regra que calcula cada elemento a partir de sua posição. Essa regra é a <strong>lei de formação</strong>.</p>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Construa a matriz <i>A</i> = (<i>a</i><sub><i>ij</i></sub>) de ordem 2 &times; 2 em que <i>a</i><sub><i>ij</i></sub> = <i>i</i> + 2<i>j</i>.</p>
                <p><i>a</i><sub>11</sub> = 1 + 2&middot;1 = 3 &nbsp;|&nbsp; <i>a</i><sub>12</sub> = 1 + 2&middot;2 = 5 &nbsp;|&nbsp; <i>a</i><sub>21</sub> = 2 + 2&middot;1 = 4 &nbsp;|&nbsp; <i>a</i><sub>22</sub> = 2 + 2&middot;2 = 6</p>
                <p>Logo, <i>A</i> = <?= M('3 5 ; 4 6') ?>.</p>
            </div>

            <h2>Tipos especiais de matrizes</h2>

            <ul>
                <li><strong>Matriz linha:</strong> possui uma só linha (ordem 1 &times; <i>n</i>). Exemplo: <?= M('2 −3 5') ?>.</li>
                <li><strong>Matriz coluna:</strong> possui uma só coluna (ordem <i>m</i> &times; 1). Exemplo: <?= M('4 ; 0 ; −1') ?>.</li>
                <li><strong>Matriz nula:</strong> todos os elementos são iguais a zero. Indica-se por <i>O</i>. Exemplo: <?= M('0 0 ; 0 0') ?>.</li>
                <li><strong>Matriz quadrada:</strong> tem o mesmo número de linhas e colunas (<i>m</i> = <i>n</i>). Diz-se que é de ordem <i>n</i>.</li>
            </ul>

            <div class="destaque">
                <span class="destaque-titulo">Diagonais de uma matriz quadrada</span>
                Em uma matriz quadrada de ordem <i>n</i>, a <strong>diagonal principal</strong> é formada pelos elementos com <i>i</i> = <i>j</i> e a <strong>diagonal secundária</strong>, pelos elementos com <i>i</i> + <i>j</i> = <i>n</i> + 1.
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Em <i>B</i> = <?= M('2 7 1 ; 0 5 4 ; 9 3 6') ?>, a diagonal principal é (2, 5, 6) e a diagonal secundária é (1, 5, 9).</p>
            </div>

            <p>A partir das diagonais, definem-se outros tipos de matriz quadrada:</p>

            <ul>
                <li><strong>Matriz diagonal:</strong> todos os elementos fora da diagonal principal são nulos (<i>a</i><sub><i>ij</i></sub> = 0 para <i>i</i> &ne; <i>j</i>). Exemplo: <?= M('3 0 0 ; 0 −2 0 ; 0 0 5') ?>.</li>
                <li><strong>Matriz identidade</strong> (<i>I</i><sub><i>n</i></sub>): é a matriz diagonal em que todos os elementos da diagonal principal valem 1. Exemplos: <i>I</i><sub>2</sub> = <?= M('1 0 ; 0 1') ?> e <i>I</i><sub>3</sub> = <?= M('1 0 0 ; 0 1 0 ; 0 0 1') ?>.</li>
                <li><strong>Matriz triangular:</strong> todos os elementos acima (triangular inferior) ou abaixo (triangular superior) da diagonal principal são nulos. Exemplo de triangular superior: <?= M('1 2 3 ; 0 4 5 ; 0 0 6') ?>.</li>
            </ul>

            <div class="destaque">
                <span class="destaque-titulo">Atenção</span>
                A matriz identidade só existe na forma quadrada. A matriz <?= M('1 0 ; 1 0') ?> <strong>não</strong> é identidade, pois o elemento <i>a</i><sub>21</sub> deveria ser 0 e o <i>a</i><sub>22</sub> deveria ser 1.
            </div>

            <h2>Igualdade de matrizes</h2>

            <div class="destaque">
                <span class="destaque-titulo">Definição</span>
                Duas matrizes <i>A</i> = (<i>a</i><sub><i>ij</i></sub>) e <i>B</i> = (<i>b</i><sub><i>ij</i></sub>) são <strong>iguais</strong> quando têm a mesma ordem e todos os elementos correspondentes são iguais: <i>a</i><sub><i>ij</i></sub> = <i>b</i><sub><i>ij</i></sub> para todo <i>i</i> e todo <i>j</i>.
            </div>

            <div class="exemplo">
                <span class="exemplo-titulo">Exemplo</span>
                <p>Determine <i>x</i> e <i>y</i> para que <?= M('x+y 3 ; 2 x−y') ?> = <?= M('5 3 ; 2 1') ?>.</p>
                <p>Igualando os elementos correspondentes: <i>x</i> + <i>y</i> = 5 e <i>x</i> &minus; <i>y</i> = 1. Somando as duas equações, 2<i>x</i> = 6, então <i>x</i> = 3 e, portanto, <i>y</i> = 2.</p>
            </div>

            <h2>Resumo</h2>

            <ul>
                <li>Matriz <i>m</i> &times; <i>n</i> tem <i>m</i> linhas e <i>n</i> colunas; <i>a</i><sub><i>ij</i></sub> está na linha <i>i</i> e coluna <i>j</i>.</li>
                <li>Matriz quadrada: <i>m</i> = <i>n</i>. Diagonal principal: <i>i</i> = <i>j</i>.</li>
                <li>Identidade: 1 na diagonal principal e 0 nos demais elementos.</li>
                <li>Matrizes iguais: mesma ordem e elementos correspondentes iguais.</li>
            </ul>
        </div>

        <div class="acoes-fim">
            <?php if ($concluidas >= 1): ?>
                <span class="badge badge-ok">Aula concluída</span>
                <a href="aula2.php" class="btn btn-primario">Ir para a Aula 2</a>
            <?php else: ?>
                <form method="POST" action="aula1.php">
                    <button type="submit" class="btn btn-primario">Finalizar aula</button>
                </form>
            <?php endif; ?>
        </div>
    </article>

    <?php $aulaAtual = 1; include '../includes/menu_aulas.php'; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
