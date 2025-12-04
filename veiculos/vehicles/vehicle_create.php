<?php
 require_once '../../config.php'; 
 require_once CONEXAO_PATH;

$vehicle_id = $_GET['vehicle_id'] ?? die('Erro: ID do Veículo não fornecido na URL.');

try {
    // Busca dados do veículo e cliente para exibir no cabeçalho
    $sql = "SELECT V.model, V.plate, C.name 
            FROM vehicles V 
            INNER JOIN customers C ON V.customer_id = C.id 
            WHERE V.id = :id";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $vehicle_id]);
    $vehicle_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$vehicle_data) {
        die('Erro: Veículo não encontrado no banco de dados.');
    }

} catch (PDOException $e) {
    die("Erro ao carregar dados do veículo: SQLSTATE[" . $e->getCode() . "]: " . $e->getMessage());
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
    <h2>Abrir OS para o Veículo</h2>
    
    <p class="alert alert-info">
        **Cliente:** **<?php echo htmlspecialchars($vehicle_data['name']); ?>**<br>
        **Veículo:** **<?php echo htmlspecialchars($vehicle_data['model']); ?>** (Placa: <?php echo htmlspecialchars($vehicle_data['plate']); ?>)
    </p>

    <form action="service_order_process.php" method="POST">
        <input type="hidden" name="vehicle_id" value="<?php echo htmlspecialchars($vehicle_id); ?>">
        
        <div class="mb-3">
            <label for="service_description" class="form-label">Descrição do Serviço:</label>
            <textarea id="service_description" name="service_description" class="form-control" rows="4" required></textarea>
        </div>
        
        <div class="mb-3">
            <label for="total_value" class="form-label">Valor Total (R$):</label>
            <input type="number" id="total_value" name="total_value" class="form-control" step="0.01" min="0" required>
        </div>
        
        <input type="hidden" name="service_date" value="<?php echo date('Y-m-d'); ?>">
        <input type="hidden" name="status" value="Aberto">

        <button type="submit" class="btn btn-primary">Salvar Ordem de Serviço</button>
        <a href="../vehicles/vehicles_index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>