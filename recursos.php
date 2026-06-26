<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/models/Recurso.php';

requireLogin();

$erros = [];

/* ── Criar recurso ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'criar') {
    $nome       = trim($_POST['nome']       ?? '');
    $tipo       = trim($_POST['tipo']       ?? '');
    $capacidade = (int)($_POST['capacidade'] ?? 1);
    $local      = trim($_POST['localizacao'] ?? '');
    $desc       = trim($_POST['descricao']   ?? '');

    if (!$nome) $erros[] = 'Informe o nome do recurso.';
    if (!$tipo) $erros[] = 'Selecione o tipo.';

    if (empty($erros)) {
        $id = Recurso::criar($nome, $tipo, $capacidade, $local, $desc);
        if ($id) {
            setFlash('success', "Recurso \"$nome\" criado com sucesso!");
            header('Location: recursos.php');
            exit;
        } else {
            $erros[] = 'Erro ao salvar recurso. Tente novamente.';
        }
    }
}

/* ── Atualizar status ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'status') {
    $id     = (int)($_POST['id']     ?? 0);
    $status = trim($_POST['status']  ?? '');
    if ($id && in_array($status, ['available','busy','maintenance'])) {
        Recurso::atualizar($id, ['status' => $status]);
        setFlash('success', 'Status atualizado!');
    }
    header('Location: recursos.php');
    exit;
}

/* ── Filtros ── */
$busca       = trim($_GET['busca']  ?? '');
$filtStatus  = trim($_GET['status'] ?? '');

$recursos = Recurso::listar();

$filtrados = array_filter($recursos, function($r) use ($busca, $filtStatus) {
    if ($busca && !str_contains(mb_strtolower($r['nome']), mb_strtolower($busca))
               && !str_contains(mb_strtolower($r['tipo']), mb_strtolower($busca))) return false;
    if ($filtStatus && $r['status'] !== $filtStatus) return false;
    return true;
});

$iconMap = [
    'Sala'        => 'fa-users',
    'Laboratório' => 'fa-computer',
    'Auditório'   => 'fa-building',
    'Equipamento' => 'fa-video',
    'Quarto'      => 'fa-bed',
];

$pageTitle    = 'Recursos';
$pageSubtitle = 'Gestão de espaços e equipamentos';
$activeMenu   = 'recursos';

include __DIR__ . '/includes/header.php';
?>

<?php renderFlash(); ?>

<div class="page-header">
  <div class="page-header-info">
    <h1 class="page-title">Recursos Cadastrados</h1>
    <p class="page-subtitle">Visualize e gerencie salas, laboratórios, equipamentos e demais recursos</p>
  </div>
  <div class="page-header-actions">
    <button class="btn btn-primary" onclick="document.getElementById('modalNovo').style.display='flex'">
      <i class="fa-solid fa-plus"></i> Novo Recurso
    </button>
  </div>
</div>

<!-- Filtros -->
<form method="GET" action="recursos.php">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:22px;flex-wrap:wrap">
    <div class="search-input-wrap" style="max-width:320px">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" name="busca" placeholder="Buscar recurso..." value="<?= h($busca) ?>">
    </div>
    <select class="filter-select" name="status">
      <option value="">Todos os status</option>
      <option value="available"   <?= $filtStatus === 'available'   ? 'selected' : '' ?>>Disponível</option>
      <option value="busy"        <?= $filtStatus === 'busy'        ? 'selected' : '' ?>>Ocupado</option>
      <option value="maintenance" <?= $filtStatus === 'maintenance' ? 'selected' : '' ?>>Manutenção</option>
    </select>
    <button type="submit" class="btn btn-sm btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Filtrar</button>
    <a href="recursos.php" class="btn btn-sm btn-ghost"><i class="fa-solid fa-xmark"></i> Limpar</a>

    <div style="display:flex;gap:12px;margin-left:auto;flex-wrap:wrap">
      <div style="display:flex;align-items:center;gap:6px;font-size:.78rem;color:var(--gray-500)">
        <span style="width:10px;height:10px;background:var(--success);border-radius:50%;display:inline-block"></span> Disponível
      </div>
      <div style="display:flex;align-items:center;gap:6px;font-size:.78rem;color:var(--gray-500)">
        <span style="width:10px;height:10px;background:var(--danger);border-radius:50%;display:inline-block"></span> Ocupado
      </div>
      <div style="display:flex;align-items:center;gap:6px;font-size:.78rem;color:var(--gray-500)">
        <span style="width:10px;height:10px;background:var(--warning);border-radius:50%;display:inline-block"></span> Manutenção
      </div>
    </div>
  </div>
</form>

<?php if (!empty($erros)): ?>
  <div style="background:var(--danger-light);border:1px solid #fca5a5;border-radius:var(--radius);padding:14px 16px;margin-bottom:20px">
    <?php foreach ($erros as $e): ?>
      <div style="color:var(--danger);font-size:.85rem"><i class="fa-solid fa-circle-xmark"></i> <?= h($e) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<!-- Grid de recursos -->
<div class="resources-grid">
  <?php if (empty($filtrados)): ?>
    <div class="empty-state" style="grid-column:1/-1">
      <i class="fa-solid fa-box-open"></i>
      <div class="empty-state-title">Nenhum recurso encontrado</div>
    </div>
  <?php else: foreach ($filtrados as $r):
    $icon = $iconMap[$r['tipo']] ?? 'fa-chalkboard';
  ?>
    <div class="resource-card">
      <div class="resource-card-header">
        <div class="resource-card-type"><?= h($r['tipo']) ?></div>
        <div class="resource-card-name"><?= h($r['nome']) ?></div>
        <i class="fa-solid <?= $icon ?> resource-card-icon"></i>
      </div>
      <div class="resource-card-body">
        <div class="resource-card-meta">
          <div class="resource-meta-item">
            <i class="fa-solid fa-users"></i>
            <span>Capacidade: <?= (int)$r['capacidade'] ?><?= $r['tipo'] === 'Equipamento' ? ' un.' : ' pessoas' ?></span>
          </div>
          <?php if (!empty($r['localizacao'])): ?>
            <div class="resource-meta-item">
              <i class="fa-solid fa-elevator"></i>
              <span><?= h($r['localizacao']) ?></span>
            </div>
          <?php endif; ?>
        </div>
        <?php if (!empty($r['descricao'])): ?>
          <div class="text-sm text-muted" style="margin-bottom:12px"><?= h($r['descricao']) ?></div>
        <?php endif; ?>
      </div>
      <div class="resource-card-footer">
        <span class="badge <?= resourceStatusBadge($r['status']) ?>"><?= resourceStatusLabel($r['status']) ?></span>
        <div style="display:flex;gap:8px">
          <!-- Alterar status rápido -->
          <form method="POST" action="recursos.php">
            <input type="hidden" name="_action" value="status">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <select name="status" class="filter-select" style="padding:5px 28px 5px 8px;font-size:.75rem"
              onchange="this.form.submit()">
              <option value="available"   <?= $r['status']==='available'   ? 'selected':'' ?>>Disponível</option>
              <option value="busy"        <?= $r['status']==='busy'        ? 'selected':'' ?>>Ocupado</option>
              <option value="maintenance" <?= $r['status']==='maintenance' ? 'selected':'' ?>>Manutenção</option>
            </select>
          </form>
          <a href="nova-reserva.php?id_recurso=<?= $r['id'] ?>" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus"></i> Reservar
          </a>
        </div>
      </div>
    </div>
  <?php endforeach; endif; ?>
</div>

<!-- Modal Novo Recurso (CSS puro) -->
<div id="modalNovo" style="display:none;position:fixed;inset:0;background:rgba(10,22,40,.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;z-index:200;padding:20px">
  <div style="background:var(--white);border-radius:var(--radius-xl);width:100%;max-width:500px;box-shadow:var(--shadow-lg)">
    <div class="modal-header">
      <div class="modal-title"><i class="fa-solid fa-plus-circle" style="color:var(--blue-400);margin-right:8px"></i>Novo Recurso</div>
      <button type="button" class="modal-close" onclick="document.getElementById('modalNovo').style.display='none'">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form method="POST" action="recursos.php">
      <input type="hidden" name="_action" value="criar">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Nome do Recurso <span class="required">*</span></label>
          <input type="text" class="form-control" name="nome" placeholder="Ex: Sala de Reuniões C" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Tipo <span class="required">*</span></label>
            <select class="form-control" name="tipo" required>
              <option value="">Selecione...</option>
              <option>Sala</option>
              <option>Laboratório</option>
              <option>Auditório</option>
              <option>Equipamento</option>
              <option>Quarto</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Capacidade</label>
            <input type="number" class="form-control" name="capacidade" placeholder="Ex: 10" min="1" value="1">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Localização</label>
          <input type="text" class="form-control" name="localizacao" placeholder="Ex: 3º Andar, Bloco B">
        </div>
        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Descrição</label>
          <textarea class="form-control" name="descricao" rows="2" placeholder="Descrição opcional..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalNovo').style.display='none'">Cancelar</button>
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> Salvar Recurso
        </button>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
