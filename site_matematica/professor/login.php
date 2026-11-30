<?php
require_once '../config/auth.php';
require_once '../config/conexao.php';

$raiz = '../';
$erros = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erros[] = 'Preencha e-mail e senha.';
    }

    if (empty($erros)) {
        $stmt = $conexao->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ? AND tipo = 'professor'");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            $erros[] = 'E-mail ou senha inválidos.';
        } else {
            $_SESSION['usuario_id']   = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = 'professor';

            header('Location: listar.php');
            exit;
        }
    }
}

require_once '../includes/header.php';
?>

<h1>Entrar como professor</h1>

<?php if (!empty($erros)): ?>
    <div class="alerta alerta-erro" role="alert">
        <?php foreach ($erros as $erro): ?><div><?= htmlspecialchars($erro) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card form-card-estreito">
    <form method="POST" action="login.php">
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="seuemail@exemplo.com" autocomplete="email" required>
        </div>
        <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" autocomplete="current-password" required>
        </div>
        <div class="form-acoes">
            <button type="submit" class="btn btn-primario">Entrar</button>
        </div>
    </form>
    <p class="form-rodape">Não tem conta? <a href="cadastro.php">Cadastrar professor</a></p>
</div>

<?php require_once '../includes/footer.php'; ?>
