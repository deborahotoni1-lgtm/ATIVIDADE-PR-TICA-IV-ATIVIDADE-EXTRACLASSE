<?php
require_once __DIR__ . '/auth.php';
require_login();
require_once __DIR__ . '/config.php';

$user_id = $_SESSION['user_id'];

/* Contar pendentes e concluidas */
$stmt = $pdo->prepare('SELECT COUNT(*) AS total_pendentes FROM tarefas WHERE usuario_id = ? AND concluida = 0');
$stmt->execute([$user_id]); $pend = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare('SELECT COUNT(*) AS total_concluidas FROM tarefas WHERE usuario_id = ? AND concluida = 1');
$stmt->execute([$user_id]); $done = $stmt->fetchColumn() ?: 0;

/* Lista de pendentes */
$stmt = $pdo->prepare('SELECT id, titulo, descricao, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = 0 ORDER BY data_criacao ASC LIMIT 10');
$stmt->execute([$user_id]);
$pending_tasks = $stmt->fetchAll();

include __DIR__ . '/header.php';

?>
<div class="d-flex justify-content-end gap-2 mb-3">
    <a href="add_task.php" class="btn btn-primary">+ Nova Tarefa</a>
    <a href="tasks.php" class="btn btn-secondary">Ver Todas</a>
</div>

<div class="row">
  <div class="col-md-6">
    <h4>Resumo</h4>
    <canvas id="tasksChart" width="200" height="150"></canvas>
    <script>
      const ctx = document.getElementById('tasksChart');
      new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: ['Pendentes','Concluídas'],
          datasets: [{
            data: [<?= (int)$pend ?>, <?= (int)$done ?>]
          }]
        }
      });
    </script>
  </div>

  <div class="col-md-6">
    <h4>Tarefas pendentes</h4>
    <?php if (empty($pending_tasks)): ?>
      <div class="alert alert-info">Nenhuma tarefa pendente.</div>
    <?php else: ?>
      <ul class="list-group">
        <?php foreach ($pending_tasks as $t): ?>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div>
              <strong><?= e($t['titulo']) ?></strong>
              <div class="small text-muted"><?= e($t['descricao']) ?></div>
              <div class="small text-muted">Criado: <?= e($t['data_criacao']) ?></div>
            </div>
            <div class="btn-group">
              <form method="post" action="toggle_task.php" style="display:inline">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <button class="btn btn-sm btn-outline-success">Marcar como feita</button>
              </form>
              <a href="edit_task.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
              <form method="post" action="delete_task.php" onsubmit="return confirm('Remover tarefa?');" style="display:inline">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Remover</button>
              </form>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
