<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo CSS_URL; ?>headerStyles.css">
  <link rel="stylesheet" href="<?php echo COMPONENTS_URL; ?>modal/modal.css">
  <link rel="stylesheet" href="<?php echo CSS_URL; ?>passwordStyles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <title>CRUD com Bootstrap</title>
</head>

<body class="d-flex flex-column min-vh-100">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="<?php echo BASEURL; ?>index.php">CRUD</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar"
        aria-controls="navbar" aria-expanded="false" aria-label="Alternar navegação">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbar">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <!-- Clientes -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Clientes
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>customers">Gerenciar Clientes</a></li>
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>customers/add.php">Novo Cliente</a></li>
            </ul>
          </li>

          <!-- Veículos -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="fa fa-car"></i> Veículos
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>vehicles">Gerenciar Veículos</a></li>
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>vehicles/add.php">Novo Veículo</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>service_orders">Ordens de Serviço</a></li>
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>service_orders/add.php">Nova OS</a></li>
            </ul>
          </li>
          
          <!-- Ordens de Serviço (menu principal) -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="fa fa-wrench"></i> Ordens de Serviço
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>service_orders">Gerenciar Ordens de Serviço</a></li>
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>service_orders/add.php">Nova Ordem de Serviço</a></li>
            </ul>
          </li>

          <!-- Usuários -->
          <?php if (in_array($_SESSION['user']['access_level'], ['admin', 'funcionario'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Usuários
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>users">Gerenciar Usuários</a></li>
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>users/add.php">Novo Usuário</a></li>
            </ul>
          </li>
          <?php endif; ?>
        </ul>

        <!-- Perfil -->
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="fa fa-user"></i> <?php echo htmlspecialchars($_SESSION['user']['name']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 280px;">
              <li class="dropdown-header">Perfil</li>
              <li><span class="dropdown-item-text"><strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span></li>
              <li><span class="dropdown-item-text"><strong>Usuário:</strong> <?php echo htmlspecialchars($_SESSION['user']['username']); ?></span></li>
              <li><span class="dropdown-item-text"><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user']['email']); ?></span></li>
              <li><span class="dropdown-item-text"><strong>Nível:</strong> <?php echo htmlspecialchars($_SESSION['user']['access_level']); ?></span></li>
              <li><span class="dropdown-item-text"><strong>Criado:</strong> <?php echo formatDateTimeForView($_SESSION['user']['created']); ?></span></li>
              <li><span class="dropdown-item-text"><strong>Atualizado:</strong> <?php echo formatDateTimeForView($_SESSION['user']['modified']); ?></span></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?php echo MODULES_URL; ?>users/edit.php?id=<?php echo $_SESSION['user']['id']; ?>"><i class="fa fa-id-card"></i> Editar Perfil</a></li>
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal"><i class="fa fa-key"></i> Alterar Senha</a></li>
              <li><a class="dropdown-item text-danger" href="<?php echo BASEURL; ?>logout.php"><i class="fa fa-sign-out"></i> Sair</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="flex-grow-1 container py-3">
