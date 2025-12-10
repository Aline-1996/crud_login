<?php require_once __DIR__ . '/init.php'; 
    requireAccess([]);
?>

<?php include(HEADER_TEMPLATE); ?>

<?php $db = open_database(); ?>

<h1 class="mt-3">Dashboard</h1>
<hr/>

<?php if ($db) : ?> 
    <div class="row g-3">
        <div class="col-6 col-sm-4 col-md-3">
            <a href="<?php echo MODULES_URL; ?>customers/add.php" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                <i class="fa fa-plus fa-3x mb-2"></i>
                <p class="mb-0">Novo Cliente</p>
            </a>
        </div> 

        <div class="col-6 col-sm-4 col-md-3">
            <a href="<?php echo MODULES_URL; ?>customers" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                <i class="fa fa-user fa-3x mb-2"></i>
                <p class="mb-0">Clientes</p>
            </a> 
        </div>

        <div class="col-6 col-sm-4 col-md-3">
            <a href="<?php echo MODULES_URL; ?>vehicles/add.php" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                <i class="fa fa-plus fa-3x mb-2"></i>
                <p class="mb-0">Novo Veículo</p>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-md-3">
            <a href="<?php echo MODULES_URL; ?>vehicles" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                <i class="fa fa-car fa-3x mb-2"></i>
                <p class="mb-0">Veículos</p>
            </a> 
        </div>

        <div class="col-6 col-sm-4 col-md-3">
            <a href="<?php echo MODULES_URL; ?>service_orders/add.php" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                <i class="fa fa-plus fa-3x mb-2"></i>
                <p class="mb-0">Nova OS</p>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-md-3">
            <a href="<?php echo MODULES_URL; ?>service_orders" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                <i class="fa fa-wrench fa-3x mb-2"></i>
                <p class="mb-0">Ordens Serviço</p>
            </a> 
        </div>

        <?php if (in_array($_SESSION['user']['access_level'], ['admin', 'funcionario'])): ?>
            <div class="col-6 col-sm-4 col-md-3">
                <a href="<?php echo MODULES_URL; ?>users/add.php" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fa fa-plus fa-3x mb-2"></i>
                    <p class="mb-0">Novo Usuário</p>
                </a>
            </div> 

            <div class="col-6 col-sm-4 col-md-3">
                <a href="<?php echo MODULES_URL; ?>users" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fa fa-user fa-3x mb-2"></i>
                    <p class="mb-0">Usuários</p>
                </a> 
            </div>
        <?php endif; ?>
    </div>
<?php else : ?> 
    <div class="alert alert-danger" role="alert">
        <p><strong>ERRO:</strong> Não foi possível Conectar ao Banco de Dados!</p>
    </div>
<?php endif; ?> 

<?php include(FOOTER_TEMPLATE); ?>
