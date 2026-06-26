<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/models/Usuario.php';

// Já logado → vai para dashboard
if (!empty($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if (!$email || !$senha) {
        $erro = 'Preencha e-mail e senha.';
    } else {
        $usuario = Usuario::login($email, $senha);
        if ($usuario) {
            $_SESSION['usuario'] = $usuario;
            header('Location: index.php');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — ReservaFácil</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="login-page">
  <div class="login-bg-shapes"><span></span><span></span><span></span></div>

  <div class="login-panel">

    <!-- Lado esquerdo (branding) -->
    <div class="login-left">
      <div class="login-left-logo">
        <div class="login-left-logo-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <div class="login-left-logo-text">
          ReservaFácil
          <small>Sistema de Reservas</small>
        </div>
      </div>
      <h1 class="login-left-title">Gerencie suas <em>reservas</em><br>com facilidade</h1>
      <p class="login-left-desc">
        Plataforma centralizada para reserva de salas, laboratórios, equipamentos e demais recursos da sua organização.
      </p>
      <div class="login-features">
        <div class="login-feature">
          <div class="login-feature-icon"><i class="fa-solid fa-calendar-check"></i></div>
          Reservas em tempo real com verificação de disponibilidade
        </div>
        <div class="login-feature">
          <div class="login-feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
          Controle de acesso por perfil de usuário
        </div>
        <div class="login-feature">
          <div class="login-feature-icon"><i class="fa-solid fa-chart-line"></i></div>
          Dashboard com visão completa das reservas
        </div>
      </div>
    </div>

    <!-- Lado direito (formulário) -->
    <div class="login-right">
      <div class="login-form-wrap">
        <h2 class="login-form-title">Bem-vindo de volta</h2>
        <p class="login-form-sub">Insira suas credenciais para acessar o sistema</p>

        <?php if ($erro): ?>
          <div class="toast error" style="position:relative;bottom:auto;right:auto;margin-bottom:20px;max-width:100%">
            <i class="fa-solid fa-circle-xmark"></i> <?= h($erro) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

          <div class="form-group">
            <label class="form-label" for="email">
              <i class="fa-solid fa-envelope" style="color:var(--blue-400);margin-right:5px"></i>
              E-mail corporativo
            </label>
            <div class="input-group">
              <i class="input-group-icon fa-solid fa-at"></i>
              <input type="email" class="form-control" id="email" name="email"
                placeholder="seu.nome@empresa.com"
                value="<?= h($_POST['email'] ?? '') ?>" required autofocus>
            </div>
          </div>

          <div class="form-group" style="margin-bottom:8px">
            <label class="form-label" for="senha">
              <i class="fa-solid fa-lock" style="color:var(--blue-400);margin-right:5px"></i>
              Senha
            </label>
            <div class="input-group">
              <i class="input-group-icon fa-solid fa-lock"></i>
              <input type="password" class="form-control" id="senha" name="senha"
                placeholder="••••••••" required>
            </div>
          </div>

          <div style="margin-bottom:24px;margin-top:10px">
            <label style="display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--gray-600);cursor:pointer">
              <input type="checkbox" name="lembrar" style="accent-color:var(--blue-500);width:15px;height:15px">
              Lembrar acesso
            </label>
          </div>

          <button type="submit" class="btn btn-primary btn-lg btn-block">
            <i class="fa-solid fa-right-to-bracket"></i> Entrar no Sistema
          </button>

        </form>

        <div class="login-footer">
          <p>© <?= date('Y') ?> ReservaFácil · Todos os direitos reservados</p>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
