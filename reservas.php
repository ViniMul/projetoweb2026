<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/models/Reserva.php';
require_once __DIR__ . '/models/Recurso.php';

requireLogin();

/* ── Cancelar reserva (POST com _method=cancelar) ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'cancelar') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id && Reserva::cancelar($id)) {
        setFlash('warning', "Reserva #$id cancelada.");
    } else {
        setFlash('error', 'Não foi possível cancelar a reserva.');
    }
    header('Location: reservas.php');
    exit;
}

/* ── Filtros ── */
$busca    = trim($_GET['busca']    ?? '');
$dataFilt = trim($_GET['data']     ?? '');
$recurso  = (int)($_GET['recurso'] ?? 0);
$status   = trim($_GET['status']   ?? '');

$todasReservas = Reserva::listar();
$recursos      = Recurso::listar();

$filtradas = array_filter($todasReservas, function($r) use ($busca, $dataFilt, $recurso, $status) {
    if ($busca && !str_contains(mb_strtolower($r['usuario_nome'] ?? ''), mb_strtolower($busca))
               && !str_contains(mb_strtolower($r['recurso_nome'] ?? ''), mb_strtolower($busca))
               && !str_contains((string)$r['id'], $busca)) return false;
    if ($dataFilt && $r['data'] !== $dataFilt) return false;
    if ($recurso  && (int)$r['id_recurso'] !== $recurso) return false;
    if ($status   && $r['status'] !== $status) return false;
    return true;
});
$filtradas = array_values($filtradas);

/* ── Paginação ── */
$perPage     = 10;
$totalItems  = count($filtradas);
$totalPages  = max(1, (int)ceil($totalItems / $perPage));
$currentPage = max(1, min((int)($_GET['pag'] ?? 1), $totalPages));
$pagina      = array_slice($filtradas, ($currentPage - 1) * $perPage, $perPage);

$pageTitle    = 'Reservas';
$pageSubtitle = 'Listagem completa';
$activeMenu   = 'reservas';

include __DIR__ . '/includes/header.php';
?>

<?php renderFlash(); ?>

<div class="page-header">
  <div class="page-header-info">
    <h1 class="page-title">Listagem de Reservas</h1>
    <p class="page-subtitle">Gerencie e consulte todas as reservas do sistema</p>
  </div>
  <div class="page-header-actions">
    <a href="nova-reserva.php" class="btn btn-primary">
      <i class="fa-solid fa-plus"></i> Nova Reserva
    </a>
  </div>
</div>

<!-- Filtros -->
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:16px 20px">
    <form method="GET" action="reservas.php">
      <div class="filters-bar" style="margin-bottom:0">
        <div class="search-input-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="busca" placeholder="Buscar por ID, usuário ou recurso..."
            value="<?= h($busca) ?>">
        </div>
        <input type="date" class="filter-select" name="data" value="<?= h($dataFilt) ?>" title="Filtrar por data">
        <select class="filter-select" name="recurso">
          <option value="">Todos os recursos</option>
          <?php foreach ($recursos as $rec): ?>
            <option value="<?= $rec['id'] ?>" <?= $recurso == $rec['id'] ? 'selected' : '' ?>>
              <?= h($rec['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <select class="filter-select" name="status">
          <option value="">Todos os status</option>
          <option value="confirmed"  <?= $status === 'confirmed'  ? 'selected' : '' ?>>Confirmada</option>
          <option value="pending"    <?= $status === 'pending'    ? 'selected' : '' ?>>Pendente</option>
          <option value="cancelled"  <?= $status === 'cancelled'  ? 'selected' : '' ?>>Cancelada</option>
        </select>
        <button type="submit" class="btn btn-sm btn-primary">
          <i class="fa-solid fa-magnifying-glass"></i> Filtrar
        </button>
        <a href="reservas.php" class="btn btn-sm btn-ghost">
          <i class="fa-solid fa-xmark"></i> Limpar
        </a>
      </div>
    </form>
  </div>
</div>

<!-- Tabela -->
<div class="card">
  <div class="table-wrapper" style="border:none;border-radius:0">
    <table>
      <thead>
        <tr>
          <th>ID</th><th>Usuário</th><th>Recurso</th>
          <th>Data</th><th>Início</th><th>Fim</th><th>Status</th><th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pagina)): ?>
          <tr><td colspan="8">
            <div class="empty-state">
              <i class="fa-solid fa-calendar-xmark"></i>
              <div class="empty-state-title">Nenhuma reserva encontrada</div>
              <div class="empty-state-desc">Tente ajustar os filtros de busca</div>
            </div>
          </td></tr>
        <?php else: foreach ($pagina as $r): ?>
          <tr>
            <td class="td-id">#<?= $r['id'] ?></td>
            <td>
              <div class="td-user">
                <div class="td-avatar"><?= h(initials($r['usuario_nome'] ?? '')) ?></div>
                <div class="fw-600" style="font-size:.85rem"><?= h($r['usuario_nome'] ?? '—') ?></div>
              </div>
            </td>
            <td>
              <div class="fw-600" style="font-size:.85rem"><?= h($r['recurso_nome'] ?? '—') ?></div>
              <div class="text-muted text-xs"><?= h($r['recurso_tipo'] ?? '') ?></div>
            </td>
            <td><?= fmtDate($r['data']) ?></td>
            <td><span style="font-family:var(--font-mono);font-size:.8rem"><?= h($r['hora_inicio']) ?></span></td>
            <td><span style="font-family:var(--font-mono);font-size:.8rem"><?= h($r['hora_fim']) ?></span></td>
            <td><span class="badge <?= statusBadge($r['status']) ?>"><?= statusLabel($r['status']) ?></span></td>
            <td>
              <div class="td-actions">
                <a href="reserva-detalhe.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-ghost" title="Visualizar">
                  <i class="fa-solid fa-eye"></i>
                </a>
                <?php if ($r['status'] !== 'cancelled'): ?>
                  <form method="POST" action="reservas.php"
                    onsubmit="return confirm('Cancelar reserva #<?= $r['id'] ?>?')">
                    <input type="hidden" name="_action" value="cancelar">
                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-ghost" style="color:var(--danger)" title="Cancelar">
                      <i class="fa-solid fa-ban"></i>
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Paginação -->
  <div class="pagination">
    <div class="pagination-info"><?= $totalItems ?> reserva<?= $totalItems !== 1 ? 's' : '' ?> encontrada<?= $totalItems !== 1 ? 's' : '' ?></div>
    <?php if ($totalPages > 1):
      $qs = http_build_query(array_filter(['busca' => $busca, 'data' => $dataFilt, 'recurso' => $recurso ?: '', 'status' => $status]));
    ?>
    <div style="display:flex;gap:4px">
      <a href="?<?= $qs ?>&pag=<?= max(1, $currentPage-1) ?>" class="page-btn" <?= $currentPage===1 ? 'style="opacity:.4;pointer-events:none"' : '' ?>>
        <i class="fa-solid fa-chevron-left" style="font-size:.7rem"></i>
      </a>
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="?<?= $qs ?>&pag=<?= $p ?>" class="page-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
      <?php endfor; ?>
      <a href="?<?= $qs ?>&pag=<?= min($totalPages, $currentPage+1) ?>" class="page-btn" <?= $currentPage===$totalPages ? 'style="opacity:.4;pointer-events:none"' : '' ?>>
        <i class="fa-solid fa-chevron-right" style="font-size:.7rem"></i>
      </a>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
