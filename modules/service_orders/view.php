<?php
require_once('functions.php');
view($_GET['id'] ?? null);
?>

<?php include(HEADER_TEMPLATE); ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-clipboard-list"></i> Detalhes da Ordem de Serviço</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <?php if (!empty($service_order)) : ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Ordem de Serviço #<?php echo str_pad($service_order['id'], 5, '0', STR_PAD_LEFT); ?></h5>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-4">Data de Abertura:</dt>
                            <dd class="col-sm-8"><?php echo date('d/m/Y H:i', strtotime($service_order['created'])); ?></dd>

                            <dt class="col-sm-4">Última Atualização:</dt>
                            <dd class="col-sm-8"><?php echo date('d/m/Y H:i', strtotime($service_order['modified'])); ?></dd>

                            <dt class="col-sm-4">Status:</dt>
                            <dd class="col-sm-8">
                                <?php 
                                    $statusClass = '';
                                    $statusText = '';
                                    switch($service_order['status']) {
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
                            </dd>

                            <dt class="col-sm-4">Valor Total:</dt>
                            <dd class="col-sm-8"><strong>R$ <?php echo number_format($service_order['total_value'], 2, ',', '.'); ?></strong></dd>
                        </dl>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Descrição do Serviço</h5>
                    </div>
                    <div class="card-body">
                        <p><?php echo nl2br(htmlspecialchars($service_order['description'])); ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Proprietário</h5>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Nome:</dt>
                            <dd class="col-sm-7"><strong><?php echo htmlspecialchars($service_order['customer_name']); ?></strong></dd>

                            <dt class="col-sm-5">CPF:</dt>
                            <dd class="col-sm-7"><?php echo htmlspecialchars($service_order['cpf']); ?></dd>

                            <dt class="col-sm-5">Telefone:</dt>
                            <dd class="col-sm-7"><?php echo htmlspecialchars($service_order['phone']); ?></dd>
                        </dl>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Veículo</h5>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Marca:</dt>
                            <dd class="col-sm-7"><strong><?php echo htmlspecialchars($service_order['brand']); ?></strong></dd>

                            <dt class="col-sm-5">Modelo:</dt>
                            <dd class="col-sm-7"><?php echo htmlspecialchars($service_order['model']); ?></dd>

                            <dt class="col-sm-5">Ano:</dt>
                            <dd class="col-sm-7"><?php echo $service_order['year']; ?></dd>

                            <dt class="col-sm-5">Placa:</dt>
                            <dd class="col-sm-7"><span class="badge bg-secondary"><?php echo strtoupper($service_order['plate']); ?></span></dd>

                            <dt class="col-sm-5">Cor:</dt>
                            <dd class="col-sm-7"><?php echo htmlspecialchars($service_order['color'] ?? 'N/A'); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="print.php?id=<?php echo $service_order['id']; ?>" class="btn btn-info" target="_blank">
                        <i class="fas fa-print"></i> Imprimir / PDF
                    </a>
                    <a href="edit.php?id=<?php echo $service_order['id']; ?>" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="delete.php?id=<?php echo $service_order['id']; ?>" class="btn btn-danger" onclick="return confirm('Tem certeza?')">
                        <i class="fas fa-trash"></i> Deletar
                    </a>
                </div>
            </div>
        </div>
    <?php else : ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> Ordem de Serviço não encontrada.
        </div>
    <?php endif; ?>
</div>

<?php include(FOOTER_TEMPLATE); ?>
