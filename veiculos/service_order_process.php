<?php
// Caminho Corrigido: Sobe dois níveis (de 'veiculos' para 'crud_login', e depois para 'programadorweb')
require_once '../../conexao.php'; 
// Isso procurará o arquivo em: C:\xampp\htdocs\programadorweb\conexao.php 

// 1. Recebe e valida os dados ESSENCIAIS
$vehicle_id = $_POST['vehicle_id'] ?? null;
$service_description = $_POST['service_description'] ?? null;
$total_value = $_POST['total_value'] ?? null;
$service_date = $_POST['service_date'] ?? date('Y-m-d'); // Recebe ou usa a data atual
$status = $_POST['status'] ?? 'Aberto'; // Recebe ou usa 'Aberto'

// 2. Validação dos campos obrigatórios
if (empty($vehicle_id) || empty($service_description) || $total_value === null) {
    // ⚠️ Se este erro aparecer, significa que o vehicle_id não está vindo do formulário.
    die("Erro: Dados obrigatórios (ID do Veículo, Descrição ou Valor) não foram preenchidos.");
}

try {
    // 3. Comando INSERT
    $sql = "INSERT INTO service_orders (vehicle_id, service_description, total_value, service_date, status) 
            VALUES (:vehicle_id, :description, :value, :date, :status)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':vehicle_id' => $vehicle_id,
        ':description' => $service_description,
        ':value' => $total_value,
        ':date' => $service_date,
        ':status' => $status
    ]);

    // 4. Redireciona para a listagem após o sucesso
    header("Location: service_orders_index.php?success=1");
    exit;

} catch (PDOException $e) {
    // 5. Trata erros de banco de dados
    if ($e->getCode() == 23000) { // Ex: Chave Estrangeira (se o ID do veículo for inválido)
        die("Erro de Banco de Dados: Veículo inexistente ou falha na integridade referencial.");
    }
    die("Erro ao salvar Ordem de Serviço: " . $e->getMessage());
}
?>