<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

exigirProfessor();

$raiz = '../';
$erros = [];
$dados = [
    'pergunta'         => '',
    'alternativaA'     => '',
    'alternativaB'     => '',
    'alternativaC'     => '',
    'alternativaD'     => '',
    'alternativaE'     => '',
    'resposta_correta' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados['pergunta']         = trim($_POST['pergunta'] ?? '');
    $dados['alternativaA']     = trim($_POST['alternativaA'] ?? '');
    $dados['alternativaB']     = trim($_POST['alternativaB'] ?? '');
    $dados['alternativaC']     = trim($_POST['alternativaC'] ?? '');
    $dados['alternativaD']     = trim($_POST['alternativaD'] ?? '');
    $dados['alternativaE']     = trim($_POST['alternativaE'] ?? '');
    $dados['resposta_correta'] = trim($_POST['resposta_correta'] ?? '');

    if (in_array('', $dados, true)) {
        $erros[] = 'Preencha todos os campos.';
    }

    if (!in_array($dados['resposta_correta'], ['A', 'B', 'C', 'D', 'E'])) {
        $erros[] = 'A resposta correta deve ser A, B, C, D ou E.';
    }

    if (empty($erros)) {
        $stmt = $conexao->prepare(
            "INSERT INTO questoes (pergunta, alternativaA, alternativaB, alternativaC, alternativaD, alternativaE, resposta_correta)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $dados['pergunta'],
            $dados['alternativaA'],
            $dados['alternativaB'],
            $dados['alternativaC'],
            $dados['alternativaD'],
            $dados['alternativaE'],
            $dados['resposta_correta'],
        ]);

        header('Location: listar.php?msg=cadastrado');
        exit;
    }
}

require_once '../includes/header.php';
?>

<h1>Cadastrar questão</h1>

<?php if (!empty($erros)): ?>
    <div class="alerta alerta-erro" role="alert">
        <?php foreach ($erros as $erro): ?><div><?= htmlspecialchars($erro) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card form-card-largo">
    <form method="POST" action="cadastrar.php">
        <div class="form-group">
            <label for="pergunta">Pergunta</label>
            <textarea id="pergunta" name="pergunta" required><?= htmlspecialchars($dados['pergunta']) ?></textarea>
            <small class="dica-notacao">Para escrever uma matriz, use colchetes duplos: [[1 2 ; 3 4]] (elementos separados por espaço e linhas por ponto e vírgula).</small>
        </div>

        <?php foreach (['A', 'B', 'C', 'D', 'E'] as $letra): ?>
            <div class="form-group">
                <label for="alternativa<?= $letra ?>">Alternativa <?= $letra ?></label>
                <input type="text" id="alternativa<?= $letra ?>" name="alternativa<?= $letra ?>" value="<?= htmlspecialchars($dados['alternativa' . $letra] ?? '') ?>" maxlength="255" required>
            </div>
        <?php endforeach; ?>

        <div class="form-group">
            <label for="resposta_correta">Resposta correta</label>
            <select id="resposta_correta" name="resposta_correta" required>
                <option value="">Selecione</option>
                <?php foreach (['A', 'B', 'C', 'D', 'E'] as $letra): ?>
                    <option value="<?= $letra ?>" <?= $dados['resposta_correta'] === $letra ? 'selected' : '' ?>><?= $letra ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-acoes">
            <a href="listar.php" class="btn">Cancelar</a>
            <button type="submit" class="btn btn-primario">Cadastrar questão</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
