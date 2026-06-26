<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/models/Reserva.php';

requireLogin();

$id      = (int)($_GET['id'] ?? 0);
$reserva = $id ? Reserva::buscarPorId($id) : null;

if (!$reserva) {
    setFlash('error', 'Reserva não encontrada.');
    header('Location: reservas.php');
    exit;
}

$pageTitle    = "Reserva #$id";
$pageSubtitle = 'Detalhes';
$activeMenu   = 'reservas';

include __DIR__ . '/includes/header.php';
?>

<?php renderFlash(); ?>

<div class="page-header">
  <div class="page-header-info">
    <h1 class="page-title">Reserva #<?= $reserva['id'] ?></h1>
    <p class="page-subtitle">Detalhes completos do agendamento</p>
  </div>
  <div class="page-header-actions">
    <a href="reservas.php" class="btn btn-secondary">
      <i class="fa-solid fa-arrow-left"></i> Voltar
    </a>
  </div>
</div>

<div class="card" style="max-width:600px">
  <div class="card-body">
    <div style="display:flex;flex-direction:column;gap:18px">

      <div style="background:var(--blue-50);border-radius:var(--radius);padding:16px 18px">
        <div class="text-xs text-muted mb-4">RECURSO</div>
        <div class="fw-700" style="font-size:1.1rem"><?= h($reserva['recurso_nome'] ?? '—') ?></div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div>
          <div class="text-xs text-muted mb-4">USUÁRIO</div>
          <div class="fw-600"><?= h($reserva['usuario_nome'] ?? '—') ?></div>
        </div>
        <div>
          <div class="text-xs text-muted mb-4">STATUS</div>
          <span class="badge <?= statusBadge($reserva['status']) ?>"><?= statusLabel($reserva['status']) ?></span>
        </div>
        <div>
          <div class="text-xs text-muted mb-4">DATA</div>
          <div class="fw-600"><?= fmtDate($reserva['data']) ?></div>
        </div>
        <div>
          <div class="text-xs text-muted mb-4">HORÁRIO</div>
          <div class="fw-600" style="font-family:var(--font-mono)">
            <?= h($reserva['hora_inicio']) ?> – <?= h($reserva['hora_fim']) ?>
          </div>
        </div>
      </div>

      <?php if (!empty($reserva['observacao'])): ?>
        <div>
          <div class="text-xs text-muted mb-4">OBSERVAÇÃO</div>
          <div class="text-sm"><?= h($reserva['observacao']) ?></div>
        </div>
      <?php endif; ?>

      <?php if ($reserva['status'] !== 'cancelled'): ?>
        <div class="divider" style="margin:0"></div>
        <form method="POST" action="reservas.php"
          onsubmit="return confirm('Confirma o cancelamento desta reserva?')">
          <input type="hidden" name="_action" value="cancelar">
          <input type="hidden" name="id" value="<?= $reserva['id'] ?>">
          <button type="submit" class="btn btn-danger">
            <i class="fa-solid fa-ban"></i> Cancelar Reserva
          </button>
        </form>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
