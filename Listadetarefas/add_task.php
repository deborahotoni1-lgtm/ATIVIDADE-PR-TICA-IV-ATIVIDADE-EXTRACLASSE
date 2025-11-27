<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');

    if ($titulo === '') $errors[] = 'Título é obrigatório.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $titulo, $descricao]);
        header('Location: index.php'); exit;
    }
}

include __DIR__ . '/header.php';
?>
<div class="row">
  <div class="col-md-8">
    <h3>Nova Tarefa</h3>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post">
      <div class="mb-3"><label>Título</label><input name="titulo" class="form-control" required></div>
      <div class="mb-3"><label>Descrição</label><textarea name="descricao" class="form-control" rows="4"></textarea></div>
      <button class="btn btn-primary">Adicionar</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
