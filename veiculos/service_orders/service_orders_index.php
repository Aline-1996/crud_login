<?php
// 1. Inclui o arquivo que DEFINE a constante CONEXAO_PATH
require_once '../../../config.php'; 

// 2. Usa a constante para INCLUIR o arquivo de conexão
require_once CONEXAO_PATH;

try {
    // DOUBLE INNER JOIN: para obter dados das 3 tabelas
    $sql = "SELECT
                SO.id AS os_id,
                SO.service_description,
                SO.status,
                SO.total_value,
                V.model AS vehicle_model,
                V.plate,
                C.name AS customer_name
            FROM
                service_orders SO
            INNER JOIN
                vehicles V ON SO.vehicle_id = V.id  
            INNER JOIN
                customers C ON V.customer_id = C.id 
            ORDER BY
                SO.id DESC";

    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao listar Ordens de Serviço: SQLSTATE[" . $e->getCode() . "]: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Ordens de Serviço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Listagem de Ordens de Serviço</h2>
    <a href="../vehicles/vehicles_index.php" class="btn btn-secondary mb-3">Voltar para Veículos</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>OS #</th>
                <th>Cliente (Dono)</th>
                <th>Veículo (Modelo / Placa)</th>
                <th>Descrição do Serviço</th>
                <th>Status</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?php echo htmlspecialchars($order['os_id']); ?></td>
                <td>**<?php echo htmlspecialchars($order['customer_name']); ?>**</td> 
                <td><?php echo htmlspecialchars($order['vehicle_model']) . ' (' . htmlspecialchars($order['plate']) . ')'; ?></td>
                <td><?php echo htmlspecialchars($order['service_description']); ?></td>
                <td><?php echo htmlspecialchars($order['status']); ?></td>
                <td>R$ <?php echo number_format($order['total_value'], 2, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Nenhuma Ordem de Serviço encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>