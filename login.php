<?php
require_once __DIR__ . '/init.php';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login - Sistema CRUD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>loginStyles.css">
    <link rel="stylesheet" href="<?php echo CSS_URL; ?>passwordStyles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
</head>

<body>

    <div class="login-container">
        <h2>Acessar Sistema</h2>

        <?php if (!empty($_SESSION['messages'])) : ?>
            <div class="alert alert-<?php echo $_SESSION['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['messages']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php clear_messages(); ?>
        <?php endif; ?>
        <form action="<?php echo BASEURL; ?>auth.php" method="post">
            <div class="mb-3">
                <label for="login" class="form-label">Usuário ou E-mail</label>
                <input type="text" id="login" name="login" class="form-control" placeholder="Digite seu usuário ou e-mail" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Senha</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Digite sua senha" required />
                    <button type="button" class="toggle-password" data-target="#password">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" id="loginButton" class="btn btn-primary w-100">Entrar</button>
            <div class="login-footer d-flex justify-content-evenly align-items-center">
                <a href="<?php echo MODULES_URL; ?>users/register.php" class="text-decoration-none col-md-5">Criar conta</a>
                <span class="text-muted col-md-2">|</span>
                <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal" class="text-decoration-none col-md-5">Esqueceu a senha?</a>
            </div>
        </form>
    </div>

    <?php
    // Inclui todos os modais
    foreach (glob(COMPONENTS_PATH . 'modal/*.php') as $modalFile) {
        include $modalFile;
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo JS_URL; ?>verifica.js"></script>
    <!-- <script src="<?php echo JS_URL; ?>togglePassword.js"></script> -->
    <script src="<?php echo JS_URL; ?>passwordStrength.js"></script>

    <script src="<?php echo JS_URL; ?>resultModal.js"></script>

    <script>
        const FORGOT_PASSWORD_URL = "<?php echo MODULES_URL; ?>users/forgot_password.php";
    </script>
    <script src="<?php echo JS_URL; ?>forgotPassword.js"></script>

</body>

</html>