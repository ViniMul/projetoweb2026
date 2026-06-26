<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/models/Reserva.php';
require_once __DIR__ . '/models/Recurso.php';
require_once __DIR__ . '/models/Usuario.php';

requireLogin();

$usuario  = usuarioLogado();
$usuarios = Usuario::listar();
$recursos = Recurso::listar();
$erros    = [];
$sucesso  = '';
$disponibilidade = null; // null | true | false

$form = [
    'id_usuario' => $_POST['id_usuario'] ?? $usuario['id'] ?? '',
    'id_recurso' => $_POST['id_recurso'] ?? '',
    'data'       => $_POST['data']       ?? '',
    'inicio'     => $_POST['inicio']     ?? '',
    'fim'        => $_POST['fim']        ?? '',
    'observacao' => $_POST['observacao'] ?? '',
];

$acao = $_POST['_acao'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validação básica
    if (!$form['id_usuario']) $erros[] = 'Selecione um usuário.';
    if (!$form['id_recurso']) $erros[] = 'Selecione um recurso.';
    if (!$form['data'])       $erros[] = 'Informe a data.';
    if (!$form['inicio'])     $erros[] = 'Informe a hora inicial.';
    if (!$form['fim'])        $erros[] = 'Informe a hora final.';
    if ($form['inicio'] && $form['fim'] && $form['inicio'] >= $form['fim'])
        $erros[] = 'A hora final deve ser maior que a hora inicial.';

    if (empty($erros)) {
        if ($acao === 'verificar') {
            // Só verifica disponibilidade, não cria
            $disponibilidade = Reserva::verificarDisponibilidade(
                (int)$form['id_recurso'],
                $form['data'],
                $form['inicio'],
                $form['fim']
            );
        } elseif ($acao === 'confirmar') {
            // Verifica de novo por segurança e cria
            $resultado = Reserva::criar(
                (int)$form['id_usuario'],
                (int)$form['id_recurso'],
                $form['data'],
                $form['inicio'],
                $form['fim'],
                $form['observacao']
            );
            if (isset($resultado['sucesso'])) {
                setFlash('success', "Reserva #{$resultado['id']} criada com sucesso!");
                header('Location: reservas.php');
                exit;
            } else {
                $erros[] = $resultado['erro'] ?? 'Erro desconhecido ao criar reserva.';
            }
        }
    }
}

$hoje = date('Y-m-d');

$pageTitle    = 'Nova Reserva';
$pageSubtitle = 'Criar agendamento';
$activeMenu   = 'nova-reserva';

include __DIR__ . '/includes/header.php';
?>

<?php renderFlash(); ?>

<div class="page-header">
  <div class="page-header-info">
    <h1 class="page-title">Nova Reserva</h1>
    <p class="page-subtitle">Preencha os dados abaixo para criar um novo agendamento</p>
  </div>
  <div class="page-header-actions">
    <a href="reservas.php" class="btn btn-secondary">
      <i class="fa-solid fa-list"></i> Ver Reservas
    </a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">

  <!-- Formulário -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title"><i class="fa-solid fa-calendar-plus" style="color:var(--blue-400);margin-right:8px"></i>Dados da Reserva</div>
        <div class="card-subtitle">Todos os campos marcados com * são obrigatórios</div>
      </div>
    </div>
    <div class="card-body">

      <?php if (!empty($erros)): ?>
        <div style="background:var(--danger-light);border:1px solid #fca5a5;border-radius:var(--radius);padding:14px 16px;margin-bottom:20px">
          <?php foreach ($erros as $e): ?>
            <div style="color:var(--danger);font-size:.85rem;display:flex;align-items:center;gap:8px">
              <i class="fa-solid fa-circle-xmark"></i> <?= h($e) ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="nova-reserva.php">

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Usuário <span class="required">*</span></label>
            <select class="form-control" name="id_usuario" required>
              <option value="">— Selecione o usuário —</option>
              <?php foreach ($usuarios as $u): ?>
                <option value="<?= $u['id'] ?>" <?= $form['id_usuario'] == $u['id'] ? 'selected' : '' ?>>
                  <?= h($u['nome']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Recurso <span class="required">*</span></label>
            <select class="form-control" name="id_recurso" required>
              <option value="">— Selecione o recurso —</option>
              <?php foreach ($recursos as $rec): ?>
                <option value="<?= $rec['id'] ?>"
                  <?= $form['id_recurso'] == $rec['id'] ? 'selected' : '' ?>
                  <?= $rec['status'] === 'maintenance' ? 'disabled' : '' ?>>
                  <?= h($rec['nome']) ?> (<?= h($rec['tipo']) ?>)
                  <?= $rec['status'] === 'maintenance' ? ' — em manutenção' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Data <span class="required">*</span></label>
          <input type="date" class="form-control" name="data"
            value="<?= h($form['data']) ?>" min="<?= $hoje ?>" required>
          <div class="form-hint">Selecione a data desejada para a reserva</div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Hora Inicial <span class="required">*</span></label>
            <input type="time" class="form-control" name="inicio"
              value="<?= h($form['inicio']) ?>" step="900" required>
          </div>
          <div class="form-group">
            <label class="form-label">Hora Final <span class="required">*</span></label>
            <input type="time" class="form-control" name="fim"
              value="<?= h($form['fim']) ?>" step="900" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Observações</label>
          <textarea class="form-control" name="observacao" rows="3"
            placeholder="Ex: Reunião de planejamento, treinamento de equipe..."><?= h($form['observacao']) ?></textarea>
          <div class="form-hint">Descreva brevemente o motivo da reserva (opcional)</div>
        </div>

        <!-- Resultado da verificação -->
        <?php if ($disponibilidade === true): ?>
          <div class="availability-box available">
            <i class="fa-solid fa-circle-check availability-box-icon"></i>
            <div class="availability-box-text">
              <strong>Disponível!</strong>
              <small>O recurso está livre no período selecionado. Clique em <strong>Confirmar Reserva</strong>.</small>
            </div>
          </div>
        <?php elseif ($disponibilidade === false): ?>
          <div class="availability-box unavailable">
            <i class="fa-solid fa-circle-xmark availability-box-icon"></i>
            <div class="availability-box-text">
              <strong>Indisponível neste horário</strong>
              <small>Já existe uma reserva para este recurso no período selecionado. Escolha outro horário ou recurso.</small>
            </div>
          </div>
        <?php endif; ?>

        <!-- Botões -->
        <div style="display:flex;gap:12px;margin-top:8px;flex-wrap:wrap">
          <button type="submit" name="_acao" value="verificar" class="btn btn-secondary" style="flex:1">
            <i class="fa-solid fa-magnifying-glass"></i> Verificar Disponibilidade
          </button>
          <button type="submit" name="_acao" value="confirmar" class="btn btn-success" style="flex:1"
            <?= $disponibilidade !== true ? 'disabled' : '' ?>>
            <i class="fa-solid fa-circle-check"></i> Confirmar Reserva
          </button>
        </div>

      </form>
    </div>
  </div>

  <!-- Painel lateral -->
  <div style="display:flex;flex-direction:column;gap:18px">

    <div class="card">
      <div class="card-body">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
          <div style="width:34px;height:34px;background:var(--blue-100);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--blue-500)">
            <i class="fa-solid fa-lightbulb"></i>
          </div>
          <div class="card-title" style="font-size:.9rem">Como funciona</div>
        </div>
        <ol style="padding-left:18px;display:flex;flex-direction:column;gap:10px">
          <li style="font-size:.82rem;color:var(--gray-600);line-height:1.5"><strong>Selecione</strong> o usuário e o recurso</li>
          <li style="font-size:.82rem;color:var(--gray-600);line-height:1.5"><strong>Defina</strong> a data e os horários</li>
          <li style="font-size:.82rem;color:var(--gray-600);line-height:1.5"><strong>Verifique</strong> a disponibilidade</li>
          <li style="font-size:.82rem;color:var(--gray-600);line-height:1.5"><strong>Confirme</strong> se estiver disponível</li>
        </ol>
      </div>
    </div>

    <!-- Status dos recursos -->
    <div class="card">
      <div class="card-header">
        <div class="card-title" style="font-size:.9rem">Status dos Recursos</div>
      </div>
      <div class="card-body" style="padding-top:12px">
        <?php
          $qtdDisp  = count(array_filter($recursos, fn($r) => $r['status'] === 'available'));
          $qtdOcup  = count(array_filter($recursos, fn($r) => $r['status'] === 'busy'));
          $qtdManut = count(array_filter($recursos, fn($r) => $r['status'] === 'maintenance'));
        ?>
        <div style="display:flex;flex-direction:column;gap:10px">
          <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;background:var(--success-light);border-radius:var(--radius-sm)">
            <div style="display:flex;align-items:center;gap:8px;font-size:.82rem;font-weight:600;color:var(--success)">
              <i class="fa-solid fa-circle-check"></i> Disponíveis
            </div>
            <span style="font-size:1rem;font-weight:700;font-family:var(--font-mono);color:var(--success)"><?= $qtdDisp ?></span>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;background:var(--danger-light);border-radius:var(--radius-sm)">
            <div style="display:flex;align-items:center;gap:8px;font-size:.82rem;font-weight:600;color:var(--danger)">
              <i class="fa-solid fa-circle-xmark"></i> Ocupados
            </div>
            <span style="font-size:1rem;font-weight:700;font-family:var(--font-mono);color:var(--danger)"><?= $qtdOcup ?></span>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;background:var(--warning-light);border-radius:var(--radius-sm)">
            <div style="display:flex;align-items:center;gap:8px;font-size:.82rem;font-weight:600;color:var(--warning)">
              <i class="fa-solid fa-wrench"></i> Manutenção
            </div>
            <span style="font-size:1rem;font-weight:700;font-family:var(--font-mono);color:var(--warning)"><?= $qtdManut ?></span>
          </div>
        </div>
        <div class="divider"></div>
        <a href="recursos.php" class="btn btn-sm btn-secondary btn-block">
          <i class="fa-solid fa-eye"></i> Ver todos os recursos
        </a>
      </div>
    </div>

  </div>
</div>

<style>
@media (max-width: 900px) {
  div[style*="grid-template-columns:1fr 360px"] { grid-template-columns: 1fr !important; }
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
