<?php
// $pageTitle   — título da aba
// $activeMenu  — 'dashboard' | 'nova-reserva' | 'reservas' | 'recursos' | 'perfil'
$usuario = usuarioLogado();
$nomeUsuario = $usuario['nome'] ?? 'Usuário';
$iniciais    = initials($nomeUsuario);
$cargo       = $usuario['cargo'] ?? '';
$dept        = $usuario['departamento'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle ?? 'Sistema de Reservas') ?> — ReservaFácil</title>
  <link rel="stylesheet" href="/projetoweb2026/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-layout">

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-icon"><i class="fa-solid fa-calendar-check"></i></div>
      <div>
        <div class="sidebar-brand-name">ReservaFácil</div>
        <div class="sidebar-brand-sub">Sistema de Reservas</div>
      </div>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-section-label">Menu Principal</div>
      <ul class="sidebar-nav">
        <li class="sidebar-nav-item">
          <a href="index.php" <?= ($activeMenu ?? '') === 'dashboard'    ? 'class="active"' : '' ?>>
            <i class="fa-solid fa-house"></i> Dashboard
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="nova-reserva.php" <?= ($activeMenu ?? '') === 'nova-reserva' ? 'class="active"' : '' ?>>
            <i class="fa-solid fa-plus-circle"></i> Nova Reserva
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="reservas.php" <?= ($activeMenu ?? '') === 'reservas'   ? 'class="active"' : '' ?>>
            <i class="fa-solid fa-calendar-days"></i> Reservas
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="recursos.php" <?= ($activeMenu ?? '') === 'recursos'   ? 'class="active"' : '' ?>>
            <i class="fa-solid fa-box-archive"></i> Recursos
          </a>
        </li>
      </ul>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-section-label">Conta</div>
      <ul class="sidebar-nav">
        <li class="sidebar-nav-item">
          <a href="perfil.php" <?= ($activeMenu ?? '') === 'perfil' ? 'class="active"' : '' ?>>
            <i class="fa-solid fa-user-circle"></i> Meu Perfil
          </a>
        </li>
        <li class="sidebar-nav-item">
          <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Sair
          </a>
        </li>
      </ul>
    </div>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="avatar"><?= h($iniciais) ?></div>
        <div class="sidebar-user-info">
          <div class="sidebar-user-name"><?= h($nomeUsuario) ?></div>
          <div class="sidebar-user-role"><?= h($cargo) ?><?= $dept ? ' · ' . h($dept) : '' ?></div>
        </div>
      </div>
    </div>
  </aside>

  <main class="main-content">
    <header class="topbar">
      <button class="icon-btn topbar-toggle" id="sidebarToggle">
        <i class="fa-solid fa-bars"></i>
      </button>
      <div class="topbar-title">
        <?= h($pageTitle ?? '') ?> <span>/ <?= h($pageSubtitle ?? '') ?></span>
      </div>
      <div class="topbar-actions">
        <div class="icon-btn" title="Notificações">
          <i class="fa-solid fa-bell"></i>
        </div>
        <a href="perfil.php">
          <div class="avatar" style="width:32px;height:32px;font-size:.75rem;cursor:pointer"><?= h($iniciais) ?></div>
        </a>
      </div>
    </header>
    <div class="page-content">
