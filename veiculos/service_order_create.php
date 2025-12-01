<?php
require_once 'conexao.php'; 

$vehicle_id = $_GET['vehicle_id'] ?? null;

if (!$vehicle_id || !is_numeric($vehicle_id)) {
    die("Erro: ID do veículo não fornecido ou inválido.");
}

// JOIN para buscar dados do veículo e o nome do cliente
try {
    $sql = "
        SELECT 
            v.brand, 
            v.model, 
            v.plate, 
            c.name AS customer_name
        FROM 
            vehicles v
        INNER JOIN 
            customers c ON v.customer_id = c.id
        WHERE 
            v.id = :id
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $vehicle_id]);
    $vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$vehicle) {
        die("Veículo não encontrado.");
    }

} catch (PDOException $e) {
    die("Erro ao buscar dados do veículo: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Abrir Ordem de Serviço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Abrir Ordem de Serviço (OS)</h2>

    <div class="alert alert-info">
        **Cliente:** <?php echo htmlspecialchars($vehicle['customer_name']); ?><br>
        **Veículo:** <?php echo htmlspecialchars($vehicle['brand'] . ' / ' . $vehicle['model']); ?> (Placa: <?php echo htmlspecialchars($vehicle['plate']); ?>)
    </div>

    <form action="service_order_process.php" method="POST">
        
        <input type="hidden" name="vehicle_id" value="<?php echo $vehicle_id; ?>"> 
        
        <div class="mb-3">
            <label for="service_description" class="form-label">Descrição do Serviço:</label>
            <textarea id="service_description" name="service_description" class="form-control" rows="4" required></textarea>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="service_date" class="form-label">Data do Serviço:</label>
                <input type="date" id="service_date" name="service_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="total_value" class="form-label">Valor Total (R$):</label>
                <input type="number" step="0.01" id="total_value" name="total_value" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Registrar Ordem de Serviço</button>
    </form>
</div>
</body>
</html>