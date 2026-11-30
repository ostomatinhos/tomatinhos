<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirProfessor();

$raiz = '../';
$erros = [];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: listar.php');
    exit;
}

$stmt = $conexao->prepare("SELECT * FROM questoes WHERE id = ?");
$stmt->execute([$id]);
$questao = $stmt->fetch();

if (!$questao) {
    header('Location: listar.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        'pergunta'         => trim($_POST['pergunta'] ?? ''),
        'alternativaA'     => trim($_POST['alternativaA'] ?? ''),
        'alternativaB'     => trim($_POST['alternativaB'] ?? ''),
        'alternativaC'     => trim($_POST['alternativaC'] ?? ''),
        'alternativaD'     => trim($_POST['alternativaD'] ?? ''),
        'alternativaE'     => trim($_POST['alternativaE'] ?? ''),
        'resposta_correta' => trim($_POST['resposta_correta'] ?? ''),
    ];

    if (in_array('', $dados, true)) {
        $erros[] = 'Preencha todos os campos.';
    }

    if (!in_array($dados['resposta_correta'], ['A', 'B', 'C', 'D', 'E'])) {
        $erros[] = 'A resposta correta deve ser A, B, C, D ou E.';
    }

    // Mantém no formulário o que o professor digitou
    $questao = array_merge($questao, $dados);

    if (empty($erros)) {
        $stmt = $conexao->prepare(
            "UPDATE questoes
                SET pergunta = ?, alternativaA = ?, alternativaB = ?, alternativaC = ?,
                    alternativaD = ?, alternativaE = ?, resposta_correta = ?
              WHERE id = ?"
        );
        $stmt->execute([
            $dados['pergunta'],
            $dados['alternativaA'],
            $dados['alternativaB'],
            $dados['alternativaC'],
            $dados['alternativaD'],
            $dados['alternativaE'],
            $dados['resposta_correta'],
            $id,
        ]);

        header('Location: listar.php?msg=editado');
        exit;
    }
}

require_once '../includes/header.php';
?>

<h1>Editar questão</h1>

<?php if (!empty($erros)): ?>
    <div class="alerta alerta-erro" role="alert">
        <?php foreach ($erros as $erro): ?><div><?= htmlspecialchars($erro) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card form-card-largo">
    <form method="POST" action="editar.php?id=<?= $id ?>">
        <div class="form-group">
            <label for="pergunta">Pergunta</label>
            <textarea id="pergunta" name="pergunta" required><?= htmlspecialchars($questao['pergunta']) ?></textarea>
            <small class="dica-notacao">Para escrever uma matriz, use colchetes duplos: [[1 2 ; 3 4]] (elementos separados por espaço e linhas por ponto e vírgula).</small>
        </div>

        <?php foreach (['A', 'B', 'C', 'D', 'E'] as $letra): ?>
            <div class="form-group">
                <label for="alternativa<?= $letra ?>">Alternativa <?= $letra ?></label>
                <input type="text" id="alternativa<?= $letra ?>" name="alternativa<?= $letra ?>" value="<?= htmlspecialchars($questao['alternativa' . $letra] ?? '') ?>" maxlength="255" required>
            </div>
        <?php endforeach; ?>

        <div class="form-group">
            <label for="resposta_correta">Resposta correta</label>
            <select id="resposta_correta" name="resposta_correta" required>
                <option value="">Selecione</option>
                <?php foreach (['A', 'B', 'C', 'D', 'E'] as $letra): ?>
                    <option value="<?= $letra ?>" <?= $questao['resposta_correta'] === $letra ? 'selected' : '' ?>><?= $letra ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-acoes">
            <a href="listar.php" class="btn">Cancelar</a>
            <button type="submit" class="btn btn-primario">Salvar alterações</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
