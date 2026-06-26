<?php
if (session_status() === PHP_SESSION_NONE) session_start();

/* ── Redireciona para login se não autenticado ── */
function requireLogin(): void {
    if (empty($_SESSION['usuario'])) {
        header('Location: login.php');
        exit;
    }
}

/* ── Usuário logado ── */
function usuarioLogado(): array {
    return $_SESSION['usuario'] ?? [];
}

/* ── Helpers de apresentação ── */
function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function fmtDate(string $d): string {
    if (!$d) return '—';
    [$y, $m, $day] = explode('-', $d);
    return "$day/$m/$y";
}

function initials(string $nome): string {
    $partes = array_filter(explode(' ', $nome));
    return implode('', array_map(fn($p) => mb_strtoupper($p[0]), array_slice($partes, 0, 2)));
}

function statusLabel(string $s): string {
    return ['confirmed' => 'Confirmada', 'pending' => 'Pendente', 'cancelled' => 'Cancelada'][$s] ?? $s;
}

function statusBadge(string $s): string {
    return ['confirmed' => 'badge-confirmed', 'pending' => 'badge-pending', 'cancelled' => 'badge-cancelled'][$s] ?? '';
}

function resourceStatusLabel(string $s): string {
    return ['available' => 'Disponível', 'busy' => 'Ocupado', 'maintenance' => 'Manutenção'][$s] ?? $s;
}

function resourceStatusBadge(string $s): string {
    return ['available' => 'badge-available', 'busy' => 'badge-busy', 'maintenance' => 'badge-maintenance'][$s] ?? '';
}

/* ── Flash messages (feedback após redirect) ── */
function setFlash(string $tipo, string $msg): void {
    $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg];
}

function getFlash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function renderFlash(): void {
    $f = getFlash();
    if (!$f) return;
    $icons = ['success' => 'fa-circle-check', 'error' => 'fa-circle-xmark', 'warning' => 'fa-triangle-exclamation', 'info' => 'fa-circle-info'];
    $icon  = $icons[$f['tipo']] ?? $icons['info'];
    echo <<<HTML
    <div class="toast {$f['tipo']}" id="autoToast" style="position:fixed;bottom:24px;right:24px;z-index:300;min-width:240px;max-width:360px">
      <i class="fa-solid {$icon}"></i> {$f['msg']}
    </div>
    <script>
      setTimeout(() => {
        const t = document.getElementById('autoToast');
        if (t) { t.style.opacity='0'; t.style.transition='opacity .4s'; setTimeout(()=>t.remove(),400); }
      }, 3500);
    </script>
    HTML;
}
