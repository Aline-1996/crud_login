<?php
require_once 'conexao.php';

$vehicle_id = $_POST['vehicle_id'] ?? null;
$description = $_POST['service_description'] ?? null;
$date = $_POST['service_date'] ?? null;
$value = $_POST['total_value'] ?? null;

if (!$vehicle_id || !$description || !$date || !$value) {
    die("Erro: Todos os campos da Ordem de Serviço são obrigatórios.");
}

try {
    $sql = "INSERT INTO service_orders 
                (vehicle_id, service_description, service_date, total_value, status) 
            VALUES 
                (:vid, :description, :date, :value, 'Aberto')"; // Status inicial 'Aberto'
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':vid' => $vehicle_id,
        ':description' => $description,
        ':date' => $date,
        ':value' => $value
    ]);

    header('Location: service_orders_index.php?status=created');
    exit;
    
} catch (PDOException $e) {
    die("Erro ao registrar Ordem de Serviço: " . $e->getMessage());
}
?>