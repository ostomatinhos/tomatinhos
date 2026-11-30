<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirProfessor();

$raiz = '../';

$stmt = $conexao->query("SELECT * FROM questoes ORDER BY id");
$questoes = $stmt->fetchAll();

$mensagem = $_GET['msg'] ?? '';

require_once '../includes/header.php';
?>

<div class="topo-pagina">
    <h1>Questões</h1>
    <a href="cadastrar.php" class="btn btn-primario">Nova questão</a>
</div>

<?php if ($mensagem === 'cadastrado'): ?>
    <div class="alerta alerta-sucesso">Questão cadastrada com sucesso!</div>
<?php elseif ($mensagem === 'editado'): ?>
    <div class="alerta alerta-sucesso">Questão atualizada com sucesso!</div>
<?php elseif ($mensagem === 'excluido'): ?>
    <div class="alerta alerta-sucesso">Questão excluída.</div>
<?php endif; ?>

<?php if (empty($questoes)): ?>
    <div class="empty-state"><p>Nenhuma questão cadastrada.</p></div>
<?php else: ?>
    <div class="tabela-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Pergunta</th>
                <th>A</th>
                <th>B</th>
                <th>C</th>
                <th>D</th>
                <th>E</th>
                <th>Correta</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($questoes as $q): ?>
                <tr>
                    <td><?= $q['id'] ?></td>
                    <td class="pergunta"><?= fm($q['pergunta']) ?></td>
                    <td><?= fm($q['alternativaA']) ?></td>
                    <td><?= fm($q['alternativaB']) ?></td>
                    <td><?= fm($q['alternativaC']) ?></td>
                    <td><?= fm($q['alternativaD']) ?></td>
                    <td><?= fm($q['alternativaE'] ?? '') ?></td>
                    <td><span class="badge"><?= htmlspecialchars($q['resposta_correta']) ?></span></td>
                    <td>
                        <div class="acoes-tabela">
                            <a href="editar.php?id=<?= $q['id'] ?>" class="btn btn-pequeno">Editar</a>
                            <a href="excluir.php?id=<?= $q['id'] ?>" class="btn btn-pequeno btn-perigo-suave">Excluir</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
