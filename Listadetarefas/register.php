<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    $senha2 = $_POST['senha2'] ?? '';

    if ($nome === '') $errors[] = 'Nome obrigatório.';
    if (!$email) $errors[] = 'Email inválido.';
    if (strlen($senha) < 6) $errors[] = 'Senha deve ter ao menos 6 caracteres.';
    if ($senha !== $senha2) $errors[] = 'Senhas não conferem.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email já cadastrado.';
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
            $stmt->execute([$nome, $email, $hash]);
            header('Location: login.php'); exit;
        }
    }
}

include __DIR__ . '/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Registrar</h2>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post">
      <div class="mb-3"><label>Nome</label><input name="nome" class="form-control" required></div>
      <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="mb-3"><label>Senha</label><input type="password" name="senha" class="form-control" required></div>
      <div class="mb-3"><label>Confirmar Senha</label><input type="password" name="senha2" class="form-control" required></div>
      <button class="btn btn-success">Registrar</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
