<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

if (is_logged_in()) {
    header('Location: index.php'); exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (!$email) $errors[] = 'Email inválido.';
    if (empty($senha)) $errors[] = 'Senha obrigatória.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id, senha FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            header('Location: index.php'); exit;
        } else {
            $errors[] = 'Credenciais inválidas.';
        }
    }
}

include __DIR__ . '/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Entrar</h2>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post">
      <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="mb-3"><label>Senha</label><input type="password" name="senha" class="form-control" required></div>
      <button class="btn btn-primary">Entrar</button>
      <a href="register.php" class="btn btn-secondary mt-2">Criar usuário</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
