<?php
require_once 'conexao.php';

$upload_dir = __DIR__ . '/uploads/'; 
$photo_filename = null; 

// 1. Verificar e Processar Upload da Imagem
if (isset($_FILES['car_photo']) && $_FILES['car_photo']['error'] === UPLOAD_ERR_OK) {
    $file_tmp_name = $_FILES['car_photo']['tmp_name'];
    $file_original_name = $_FILES['car_photo']['name'];
    
    $extension = pathinfo($file_original_name, PATHINFO_EXTENSION);
    
    // 2. Gerar nome único e seguro
    $photo_filename = md5(time() . uniqid()) . '.' . $extension; 
    $destination_path = $upload_dir . $photo_filename;

    // 3. Salvar o arquivo na pasta /uploads
    if (!move_uploaded_file($file_tmp_name, $destination_path)) {
        $photo_filename = null; // Falha no upload, não salva o nome
    }
}

// Coleta dos Dados do Formulário
$customer_id = $_POST['customer_id'] ?? null;
$brand = $_POST['brand'] ?? null;
$model = $_POST['model'] ?? null;
$plate = $_POST['plate'] ?? null;
$year = $_POST['year'] ?? null;

// Validação dos dados obrigatórios
if (!$customer_id || !$brand || !$model || !$plate) {
    die("Erro: Dados obrigatórios do veículo não foram preenchidos.");
}

// 4. Salvar os dados no Banco de Dados
try {
    $sql = "INSERT INTO vehicles 
                (customer_id, brand, model, plate, year, photo_filename) 
            VALUES 
                (:cid, :brand, :model, :plate, :year, :photo_filename)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':cid' => $customer_id,
        ':brand' => $brand,
        ':model' => $model,
        ':plate' => $plate,
        ':year' => $year,
        ':photo_filename' => $photo_filename // Salva apenas o nome
    ]);

    header('Location: vehicles_index.php?status=created');
    exit;
    
} catch (PDOException $e) {
    // Apaga a foto se a inserção no DB falhar (ex: placa duplicada)
    if ($photo_filename && file_exists($destination_path)) {
        unlink($destination_path); 
    }
    // O erro #1452 (Integridade Referencial) ou #1062 (Duplicidade) apareceria aqui.
    die("Erro ao salvar veículo: " . $e->getMessage());
}
?>