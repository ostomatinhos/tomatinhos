<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

$raiz = '../';
$erros = [];
$dados = ['nome' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados['nome']  = trim($_POST['nome'] ?? '');
    $dados['email'] = trim($_POST['email'] ?? '');
    $senha          = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmar_senha'] ?? '';

    if ($dados['nome'] === '') {
        $erros[] = 'O nome é obrigatório.';
    }

    if ($dados['email'] === '') {
        $erros[] = 'O e-mail é obrigatório.';
    } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }

    if (strlen($senha) < 6) {
        $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirmarSenha) {
        $erros[] = 'As senhas não coincidem.';
    }

    if (empty($erros)) {
        $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$dados['email']]);
        if ($stmt->fetch()) {
            $erros[] = 'Já existe uma conta cadastrada com este e-mail.';
        }
    }

    if (empty($erros)) {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'professor')");
        $stmt->execute([$dados['nome'], $dados['email'], $senhaHash]);

        $_SESSION['usuario_id']   = $conexao->lastInsertId();
        $_SESSION['usuario_nome'] = $dados['nome'];
        $_SESSION['usuario_tipo'] = 'professor';

        header('Location: listar.php');
        exit;
    }
}

require_once '../includes/header.php';
?>

<h1>Cadastro de professor</h1>

<?php if (!empty($erros)): ?>
    <div class="alerta alerta-erro" role="alert">
        <?php foreach ($erros as $erro): ?><div><?= htmlspecialchars($erro) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card form-card-estreito">
    <form method="POST" action="cadastro.php">
        <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($dados['nome']) ?>" autocomplete="name" required>
        </div>
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($dados['email']) ?>" placeholder="seuemail@exemplo.com" autocomplete="email" required>
        </div>
        <div class="form-group">
            <label for="senha">Senha (mínimo 6 caracteres)</label>
            <input type="password" id="senha" name="senha" autocomplete="new-password" required>
        </div>
        <div class="form-group">
            <label for="confirmar_senha">Confirmar senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" autocomplete="new-password" required>
        </div>
        <div class="form-acoes">
            <button type="submit" class="btn btn-primario">Cadastrar</button>
        </div>
    </form>
    <p class="form-rodape">Já tem conta? <a href="login.php">Entrar</a></p>
</div>

<?php require_once '../includes/footer.php'; ?>
