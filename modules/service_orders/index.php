<?php
require_once('functions.php');
index();
?>

<?php include(HEADER_TEMPLATE); ?>

<div class="container-fluid mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-clipboard-list"></i> Ordens de Serviço</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="../vehicles/index.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-car"></i> Veículos
            </a>
            <a href="add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nova OS
            </a>
        </div>
    </div>

    <?php if (!empty($_SESSION['messages'])) : ?>
        <div class="alert alert-<?php echo $_SESSION['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['messages']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['messages']); unset($_SESSION['type']); ?>
    <?php endif; ?>

    <?php if (empty($service_orders)) : ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Nenhuma ordem de serviço aberta ainda.
            <a href="add.php">Abra a primeira agora!</a>
        </div>
    <?php else : ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th width="10%">Nº OS</th>
                        <th width="25%">Cliente</th>
                        <th width="20%">Veículo</th>
                        <th width="20%">Descrição</th>
                        <th width="10%">Valor</th>
                        <th width="10%">Status</th>
                        <th width="5%">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($service_orders as $order) : ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                            <td>
                                <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong><br>
                                <small class="text-muted">CPF: <?php echo htmlspecialchars($order['cpf']); ?></small><br>
                                <small class="text-muted">Tel: <?php echo htmlspecialchars($order['customer_phone']); ?></small>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($order['brand']); ?> <?php echo htmlspecialchars($order['model']); ?></strong><br>
                                <small class="text-muted">Placa: <?php echo strtoupper($order['plate']); ?> (<?php echo $order['year']; ?>)</small>
                            </td>
                            <td>
                                <small><?php echo substr(htmlspecialchars($order['description']), 0, 50); ?>...</small>
                            </td>
                            <td>
                                <strong>R$ <?php echo number_format($order['total_value'], 2, ',', '.'); ?></strong>
                            </td>
                            <td>
                                <?php 
                                    $statusClass = '';
                                    $statusText = '';
                                    switch($order['status']) {
                                        case 'aberta':
                                            $statusClass = 'warning';
                                            $statusText = 'Aberta';
                                            break;
                                        case 'em_andamento':
                                            $statusClass = 'info';
                                            $statusText = 'Em Andamento';
                                            break;
                                        case 'concluida':
                                            $statusClass = 'success';
                                            $statusText = 'Concluída';
                                            break;
                                        case 'cancelada':
                                            $statusClass = 'danger';
                                            $statusText = 'Cancelada';
                                            break;
                                    }
                                ?>
                                <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                            </td>
                            <td>
                                <a href="view.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info" title="Visualizar">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-danger" title="Deletar" onclick="return confirm('Tem certeza?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include(FOOTER_TEMPLATE); ?>
