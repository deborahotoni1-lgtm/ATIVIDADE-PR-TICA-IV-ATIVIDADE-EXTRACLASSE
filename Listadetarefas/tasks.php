<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/config.php';


$user_id = $_SESSION['user_id'];
$search = trim($_GET['q'] ?? '');
$filter = $_GET['status'] ?? 'all';

$sql = "SELECT id, titulo, descricao, concluida, data_criacao FROM tarefas WHERE usuario_id = ?";
$params = [$user_id];

if ($filter === 'pendentes') {
    $sql .= " AND concluida = 0";
} elseif ($filter === 'concluidas') {
    $sql .= " AND concluida = 1";
}

if ($search !== '') {
    $sql .= " AND descricao LIKE ?";
    $params[] = '%' . $search . '%';
}

$sql .= " ORDER BY data_criacao DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

include __DIR__ . '/header.php';
?>
<h3>Tarefas</h3>

<form class="row g-2 mb-3">
  <div class="col-md-4"><input class="form-control" name="q" placeholder="Buscar pela descrição" value="<?= e($search) ?>"></div>
  <div class="col-md-3">
    <select class="form-select" name="status">
      <option value="all" <?= $filter=='all'?'selected':'' ?>>Todos</option>
      <option value="pendentes" <?= $filter=='pendentes'?'selected':'' ?>>Pendentes</option>
      <option value="concluidas" <?= $filter=='concluidas'?'selected':'' ?>>Concluídas</option>
    </select>
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-primary">Filtrar</button>
    <a href="tasks.php" class="btn btn-outline-secondary">Limpar</a>
  </div>
  <div class="d-flex justify-content-end gap-2 mb-3">
    <a href="index.php" class="btn btn-primary">Página inicial</a>
</div>
</form>

<?php if (empty($tasks)): ?>
  <div class="alert alert-info">Nenhuma tarefa encontrada.</div>
<?php else: ?>
  <table class="table table-striped">
    <thead><tr><th>Título</th><th>Descrição</th><th>Status</th><th>Criado</th><th>Ações</th></tr></thead>
    <tbody>
      <?php foreach ($tasks as $t): ?>
        <tr>
          <td><?= e($t['titulo']) ?></td>
          <td><?= e($t['descricao']) ?></td>
          <td><?= $t['concluida'] ? 'Concluída' : 'Pendente' ?></td>
          <td><?= e($t['data_criacao']) ?></td>
          <td>
            <form method="post" action="toggle_task.php" style="display:inline">
              <input type="hidden" name="id" value="<?= $t['id'] ?>">
              <button class="btn btn-sm btn-outline-success"><?= $t['concluida'] ? 'Reabrir' : 'Concluir' ?></button>
            </form>
            <a href="edit_task.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
            <form method="post" action="delete_task.php" style="display:inline" onsubmit="return confirm('Remover?');">
              <input type="hidden" name="id" value="<?= $t['id'] ?>">
              <button class="btn btn-sm btn-outline-danger">Remover</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
