<?php
require_once __DIR__ . '/init.php';

// Se já estiver logado, redireciona para o dashboard
if (isset($_SESSION['user'])) {
    header('Location: ' . BASEURL . 'index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <title>Login - Sistema CRUD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo CSS_URL; ?>loginStyles.css" />
  <link rel="stylesheet" href="<?php echo CSS_URL; ?>passwordStyles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
</head>

<body data-message="<?php echo addslashes($_SESSION['messages'] ?? ''); ?>" data-type="<?php echo $_SESSION['type'] ?? ''; ?>" data-redirect="<?php echo BASEURL; ?>index.php">
  <?php clear_messages(); ?>

  <div class="login-container">
    <h2 class="text-center">Entrar</h2>
    <form method="post" action="auth.php">
      <div class="mb-3">
        <label for="login" class="form-label">Usuário ou E-mail</label>
        <input type="text" id="login" name="login" class="form-control" required />
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Senha</label>
        <div class="password-wrapper">
          <input type="password" id="password" name="password" class="form-control" required />
          <button type="button" class="toggle-password" data-target="#password"><i class="fa fa-eye"></i></button>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="<?php echo MODULES_URL; ?>users/forgot_password.php">Esqueci a senha</a>
        <a href="<?php echo MODULES_URL; ?>users/register.php">Criar conta</a>
      </div>

      <div class="mb-3 text-end">
        <button type="submit" class="btn btn-primary">Entrar</button>
      </div>
    </form>
  </div>

  <?php include(COMPONENTS_PATH . 'modal/resultModal.php'); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo JS_URL; ?>verifica.js"></script>
  <script src="<?php echo JS_URL; ?>togglePassword.js"></script>
  <script src="<?php echo COMPONENTS_URL; ?>modal/resultModal.js"></script>
</body>

</html>
