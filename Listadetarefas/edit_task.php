<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: tasks.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$task = $stmt->fetch();
if (!$task) { header('Location: tasks.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $concl = isset($_POST['concluida']) ? 1 : 0;

    if ($titulo === '') $errors[] = 'Título é obrigatório.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE tarefas SET titulo = ?, descricao = ?, concluida = ? WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$titulo, $descricao, $concl, $id, $_SESSION['user_id']]);
        header('Location: tasks.php'); exit;
    }
}

include __DIR__ . '/header.php';
?>
<div class="row">
  <div class="col-md-8">
    <h3>Editar Tarefa</h3>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post">
      <div class="mb-3"><label>Título</label><input name="titulo" class="form-control" value="<?= e($task['titulo']) ?>" required></div>
      <div class="mb-3"><label>Descrição</label><textarea name="descricao" class="form-control" rows="4"><?= e($task['descricao']) ?></textarea></div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="concluida" id="concluida" <?= $task['concluida'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="concluida">Concluída</label>
      </div>
      <button class="btn btn-primary">Salvar</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
