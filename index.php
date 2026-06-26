<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/models/Reserva.php';
require_once __DIR__ . '/models/Recurso.php';

requireLogin();

$reservas  = Reserva::listar();
$recursos  = Recurso::listar();
$hoje      = date('Y-m-d');

$totalReservas   = count($reservas);
$reservasHoje    = array_filter($reservas, fn($r) => $r['data'] === $hoje);
$confirmadas     = array_filter($reservas, fn($r) => $r['status'] === 'confirmed');
$disponíveis     = array_filter($recursos,  fn($r) => $r['status'] === 'available');

$proximas = array_slice(
    array_filter($reservas, fn($r) => $r['status'] !== 'cancelled'),
    0, 6
);
$recentes = array_slice($reservas, 0, 5);

$usuario    = usuarioLogado();
$primeiroNome = explode(' ', $usuario['nome'] ?? 'Usuário')[0];

$pageTitle    = 'Dashboard';
$pageSubtitle = 'Visão Geral';
$activeMenu   = 'dashboard';

include __DIR__ . '/includes/header.php';
?>

<?php renderFlash(); ?>

<div class="page-header">
  <div class="page-header-info">
    <h1 class="page-title">Bom dia, <?= h($primeiroNome) ?> 👋</h1>
    <p class="page-subtitle"><?= strftime('%A, %d de %B de %Y', time()) ?> · Aqui está o resumo de hoje</p>
  </div>
  <div class="page-header-actions">
    <a href="nova-reserva.php" class="btn btn-primary">
      <i class="fa-solid fa-plus"></i> Nova Reserva
    </a>
  </div>
</div>

<!-- Stat Cards -->
<div class="stat-grid">
  <div class="stat-card blue">
    <div class="stat-icon blue"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="stat-info">
      <div class="stat-label">Total de Reservas</div>
      <div class="stat-value"><?= $totalReservas ?></div>
      <div class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> este mês</div>
    </div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
    <div class="stat-info">
      <div class="stat-label">Recursos Disponíveis</div>
      <div class="stat-value"><?= count($disponíveis) ?></div>
      <div class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> de <?= count($recursos) ?> total</div>
    </div>
  </div>
  <div class="stat-card amber">
    <div class="stat-icon amber"><i class="fa-solid fa-clock"></i></div>
    <div class="stat-info">
      <div class="stat-label">Reservas do Dia</div>
      <div class="stat-value"><?= count($reservasHoje) ?></div>
      <div class="stat-change up"><i class="fa-solid fa-calendar-day"></i> hoje</div>
    </div>
  </div>
  <div class="stat-card sky">
    <div class="stat-icon sky"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="stat-info">
      <div class="stat-label">Confirmadas</div>
      <div class="stat-value"><?= count($confirmadas) ?></div>
      <div class="stat-change up"><i class="fa-solid fa-arrow-trend-up"></i> no total</div>
    </div>
  </div>
</div>

<!-- Próximas Reservas -->
<div class="card" style="margin-bottom:28px">
  <div class="card-header">
    <div>
      <div class="card-title">Próximas Reservas</div>
      <div class="card-subtitle">Reservas agendadas para os próximos dias</div>
    </div>
    <a href="reservas.php" class="btn btn-sm btn-secondary">
      Ver todas <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
  <div class="card-body">
    <div class="timeline">
      <?php if (empty($proximas)): ?>
        <div class="empty-state">
          <i class="fa-solid fa-calendar-xmark"></i>
          <div class="empty-state-title">Nenhuma reserva próxima</div>
        </div>
      <?php else: foreach ($proximas as $r): ?>
        <div class="timeline-item">
          <div class="timeline-time"><?= h($r['hora_inicio']) ?></div>
          <div class="timeline-dot">
            <div class="timeline-dot-circle"></div>
            <div class="timeline-dot-line"></div>
          </div>
          <div class="timeline-content">
            <div class="timeline-resource"><?= h($r['recurso_nome'] ?? '—') ?></div>
            <div class="timeline-user">
              <i class="fa-solid fa-user"></i>
              <?= h($r['usuario_nome'] ?? '—') ?> · <?= fmtDate($r['data']) ?>
              · <?= h($r['hora_inicio']) ?>–<?= h($r['hora_fim']) ?>
              <span class="badge <?= statusBadge($r['status']) ?>" style="margin-left:8px">
                <?= statusLabel($r['status']) ?>
              </span>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>

<!-- Reservas Recentes -->
<div class="card">
  <div class="card-header">
    <div>
      <div class="card-title">Reservas Recentes</div>
      <div class="card-subtitle">Últimas reservas registradas no sistema</div>
    </div>
    <a href="reservas.php" class="btn btn-sm btn-ghost">
      Ver todas <i class="fa-solid fa-chevron-right" style="font-size:.7rem"></i>
    </a>
  </div>
  <div class="card-body" style="padding:0">
    <div class="table-wrapper" style="border:none;border-radius:0">
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Usuário</th><th>Recurso</th>
            <th>Data</th><th>Horário</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentes)): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--gray-400);padding:40px">Nenhuma reserva encontrada.</td></tr>
          <?php else: foreach ($recentes as $r): ?>
            <tr>
              <td class="td-id">#<?= $r['id'] ?></td>
              <td>
                <div class="td-user">
                  <div class="td-avatar"><?= h(initials($r['usuario_nome'] ?? '')) ?></div>
                  <div class="fw-600" style="font-size:.85rem"><?= h($r['usuario_nome'] ?? '—') ?></div>
                </div>
              </td>
              <td><i class="fa-solid fa-location-dot" style="color:var(--blue-400);margin-right:5px"></i><?= h($r['recurso_nome'] ?? '—') ?></td>
              <td><?= fmtDate($r['data']) ?></td>
              <td><?= h($r['hora_inicio']) ?> – <?= h($r['hora_fim']) ?></td>
              <td><span class="badge <?= statusBadge($r['status']) ?>"><?= statusLabel($r['status']) ?></span></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer">
    <span class="text-sm text-muted">Exibindo as <?= count($recentes) ?> últimas reservas</span>
    <a href="nova-reserva.php" class="btn btn-sm btn-primary">
      <i class="fa-solid fa-plus"></i> Nova Reserva
    </a>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
