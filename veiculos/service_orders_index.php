<?php
require_once 'conexao.php'; 

// Lógica: Double JOIN (OS -> Veículo -> Cliente)
try {
    $sql = "
        SELECT 
            so.id,
            so.service_description,
            so.service_date,
            so.status,
            v.brand, 
            v.model,
            c.name AS customer_name -- Nome do Cliente
        FROM 
            service_orders so 
        INNER JOIN 
            vehicles v ON so.vehicle_id = v.id 
        INNER JOIN 
            customers c ON v.customer_id = c.id 
        ORDER BY 
            so.service_date DESC, so.id DESC
    ";

    $stmt = $pdo->query($sql);
    $service_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao listar Ordens de Serviço: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Ordens de Serviço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Ordens de Serviço Registradas</h2>
    
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>OS #</th>
                <th>Cliente (Tabela A)</th>
                <th>Veículo (Tabela B)</th>
                <th>Descrição do Serviço (Tabela C)</th>
                <th>Data</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($service_orders as $order): ?>
            <tr>
                <td><?php echo htmlspecialchars($order['id']); ?></td>
                <td><?php echo htmlspecialchars($order['customer_name']); ?></td> 
                <td><?php echo htmlspecialchars($order['brand'] . ' / ' . $order['model']); ?></td>
                <td><?php echo htmlspecialchars(substr($order['service_description'], 0, 50)) . '...'; ?></td>
                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($order['service_date']))); ?></td>
                <td>
                    <span class="badge bg-<?php echo ($order['status'] == 'Aberto' ? 'danger' : ($order['status'] == 'Concluído' ? 'success' : 'warning')); ?>">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="vehicles_index.php" class="btn btn-secondary">Voltar para Veículos</a></p>
</div>
</body>
</html>