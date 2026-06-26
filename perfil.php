<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/models/Usuario.php';
require_once __DIR__ . '/models/Reserva.php';

requireLogin();

$usuarioSessao = usuarioLogado();
$id = (int)$usuarioSessao['id'];

$erros   = [];
$sucesso = '';

/* ── Atualizar dados ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'atualizar') {
    $nome  = trim($_POST['nome']         ?? '');
    $email = trim($_POST['email']        ?? '');
    $cargo = trim($_POST['cargo']        ?? '');
    $dept  = trim($_POST['departamento'] ?? '');

    if (!$nome)  $erros[] = 'Nome é obrigatório.';
    if (!$email) $erros[] = 'E-mail é obrigatório.';

    if (empty($erros)) {
        if (Usuario::atualizar($id, $nome, $email, $cargo, $dept)) {
            // Atualiza sessão
            $_SESSION['usuario'] = array_merge($usuarioSessao, compact('nome','email','cargo'));
            setFlash('success', 'Dados atualizados com sucesso!');
            header('Location: perfil.php');
            exit;
        } else {
            $erros[] = 'Não foi possível salvar as alterações.';
        }
    }
}

$usuario  = Usuario::buscarPorId($id);
$reservas = Reserva::listar($id);

$totalRes    = count($reservas);
$confirmadas = count(array_filter($reservas, fn($r) => $r['status'] === 'confirmed'));
$canceladas  = count(array_filter($reservas, fn($r) => $r['status'] === 'cancelled'));

$pageTitle    = 'Meu Perfil';
$pageSubtitle = 'Minha conta';
$activeMenu   = 'perfil';

include __DIR__ . '/includes/header.php';
?>

<?php renderFlash(); ?>

<!-- Profile Hero -->
<div class="profile-header-card" style="margin-bottom:24px">
  <div class="avatar avatar-lg"><?= h(initials($usuario['nome'] ?? '')) ?></div>
  <div class="profile-header-info">
    <h2 class="profile-name"><?= h($usuario['nome'] ?? '') ?></h2>
    <div class="profile-role"><?= h($usuario['cargo'] ?? '') ?><?= !empty($usuario['departamento']) ? ' · ' . h($usuario['departamento']) : '' ?></div>
    <div class="profile-meta">
      <div class="profile-meta-item"><i class="fa-solid fa-envelope"></i> <?= h($usuario['email'] ?? '') ?></div>
      <?php if (!empty($usuario['departamento'])): ?>
        <div class="profile-meta-item"><i class="fa-solid fa-building"></i> <?= h($usuario['departamento']) ?></div>
      <?php endif; ?>
      <?php if (!empty($usuario['criado_em'])): ?>
        <div class="profile-meta-item"><i class="fa-solid fa-calendar"></i> Desde <?= date('M/Y', strtotime($usuario['criado_em'])) ?></div>
      <?php endif; ?>
    </div>
  </div>
  <div class="profile-stats">
    <div class="profile-stat">
      <span class="profile-stat-value"><?= $totalRes ?></span>
      <span class="profile-stat-label">Reservas</span>
    </div>
    <div class="profile-stat">
      <span class="profile-stat-value"><?= $confirmadas ?></span>
      <span class="profile-stat-label">Confirmadas</span>
    </div>
    <div class="profile-stat">
      <span class="profile-stat-value"><?= $canceladas ?></span>
      <span class="profile-stat-label">Canceladas</span>
    </div>
  </div>
</div>

<div class="profile-grid">

  <!-- Dados pessoais + segurança -->
  <div style="display:flex;flex-direction:column;gap:18px">

    <div class="card">
      <div class="card-header">
        <div>
          <div class="card-title"><i class="fa-solid fa-user" style="color:var(--blue-400);margin-right:8px"></i>Dados Pessoais</div>
          <div class="card-subtitle">Informações da sua conta</div>
        </div>
        <button class="btn btn-sm btn-secondary"
          onclick="document.getElementById('formEditar').style.display = document.getElementById('formEditar').style.display==='none'?'block':'none'">
          <i class="fa-solid fa-pen"></i> Editar
        </button>
      </div>
      <div class="card-body">

        <!-- Visualização -->
        <div style="display:flex;flex-direction:column;gap:16px">
          <div><div class="text-xs text-muted mb-4">NOME COMPLETO</div><div class="fw-600"><?= h($usuario['nome'] ?? '') ?></div></div>
          <div class="divider" style="margin:0"></div>
          <div><div class="text-xs text-muted mb-4">E-MAIL</div><div class="fw-600"><?= h($usuario['email'] ?? '') ?></div></div>
          <div class="divider" style="margin:0"></div>
          <div><div class="text-xs text-muted mb-4">CARGO / FUNÇÃO</div><div class="fw-600"><?= h($usuario['cargo'] ?? '—') ?></div></div>
          <div class="divider" style="margin:0"></div>
          <div><div class="text-xs text-muted mb-4">DEPARTAMENTO</div><div class="fw-600"><?= h($usuario['departamento'] ?? '—') ?></div></div>
        </div>

        <!-- Formulário de edição (oculto por padrão) -->
        <div id="formEditar" style="display:none;margin-top:24px;border-top:1px solid var(--gray-100);padding-top:20px">
          <?php if (!empty($erros)): ?>
            <div style="background:var(--danger-light);border:1px solid #fca5a5;border-radius:var(--radius);padding:12px 14px;margin-bottom:16px">
              <?php foreach ($erros as $e): ?>
                <div style="color:var(--danger);font-size:.82rem"><i class="fa-solid fa-circle-xmark"></i> <?= h($e) ?></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <form method="POST" action="perfil.php">
            <input type="hidden" name="_action" value="atualizar">
            <div class="form-group">
              <label class="form-label">Nome Completo <span class="required">*</span></label>
              <input type="text" class="form-control" name="nome" value="<?= h($usuario['nome'] ?? '') ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">E-mail <span class="required">*</span></label>
              <input type="email" class="form-control" name="email" value="<?= h($usuario['email'] ?? '') ?>" required>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Cargo</label>
                <input type="text" class="form-control" name="cargo" value="<?= h($usuario['cargo'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Departamento</label>
                <input type="text" class="form-control" name="departamento" value="<?= h($usuario['departamento'] ?? '') ?>">
              </div>
            </div>
            <div style="display:flex;gap:10px">
              <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-floppy-disk"></i> Salvar
              </button>
              <button type="button" class="btn btn-secondary btn-sm"
                onclick="document.getElementById('formEditar').style.display='none'">
                Cancelar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Segurança (informativo) -->
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-lock" style="color:var(--blue-400);margin-right:8px"></i>Segurança</div>
      </div>
      <div class="card-body">
        <div style="display:flex;align-items:center;justify-content:space-between">
          <div>
            <div class="fw-600 text-sm">Senha</div>
            <div class="text-xs text-muted">Última alteração: —</div>
          </div>
          <span class="badge badge-info">Funcionalidade em breve</span>
        </div>
      </div>
    </div>

  </div>

  <!-- Histórico de reservas -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title"><i class="fa-solid fa-clock-rotate-left" style="color:var(--blue-400);margin-right:8px"></i>Histórico de Reservas</div>
        <div class="card-subtitle">Todas as suas reservas no sistema</div>
      </div>
      <a href="nova-reserva.php" class="btn btn-sm btn-primary">
        <i class="fa-solid fa-plus"></i> Nova
      </a>
    </div>
    <div class="card-body" style="padding:0">
      <div class="table-wrapper" style="border:none;border-radius:0">
        <table>
          <thead>
            <tr><th>ID</th><th>Recurso</th><th>Data</th><th>Horário</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php if (empty($reservas)): ?>
              <tr><td colspan="5" style="text-align:center;color:var(--gray-400);padding:40px">Nenhuma reserva encontrada.</td></tr>
            <?php else: foreach ($reservas as $r): ?>
              <tr>
                <td class="td-id">#<?= $r['id'] ?></td>
                <td><?= h($r['recurso_nome'] ?? '—') ?></td>
                <td><?= fmtDate($r['data']) ?></td>
                <td><span style="font-family:var(--font-mono);font-size:.8rem"><?= h($r['hora_inicio']) ?>–<?= h($r['hora_fim']) ?></span></td>
                <td><span class="badge <?= statusBadge($r['status']) ?>"><?= statusLabel($r['status']) ?></span></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer">
      <span class="text-sm text-muted"><?= $totalRes ?> reserva<?= $totalRes !== 1 ? 's' : '' ?> no total</span>
      <a href="reservas.php" class="btn btn-sm btn-ghost">
        Ver todas <i class="fa-solid fa-chevron-right" style="font-size:.7rem"></i>
      </a>
    </div>
  </div>

</div>

<?php
// Reabre formulário se houve erro
if (!empty($erros)):
?>
<script>document.getElementById('formEditar').style.display='block';</script>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
