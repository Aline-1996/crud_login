<?php
// Saia da pasta 'vehicles' e procure na pasta imediatamente superior ('veiculos')
require_once '../conexao.php';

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

<?php
// Inclua seu arquivo de conexão PDO aqui.
require_once 'conexao.php';

// Define o diretório onde as imagens serão salvas. Crie esta pasta na raiz do projeto.
$upload_dir = __DIR__ . '/uploads/'; 
$photo_filename = null; // Inicializa a variável para o DB.

// --- 1. Verificar se uma imagem foi enviada ---
// Verifica se o campo existe no $_FILES e se não houve erro de upload (UPLOAD_ERR_OK = 0)
if (isset($_FILES['car_photo']) && $_FILES['car_photo']['error'] === UPLOAD_ERR_OK) {
    
    $file_tmp_name = $_FILES['car_photo']['tmp_name'];
    $file_original_name = $_FILES['car_photo']['name'];
    
    // Obtém a extensão do arquivo (ex: 'jpg', 'png')
    $extension = pathinfo($file_original_name, PATHINFO_EXTENSION);
    
    // --- 2. Gerar um nome único para a imagem ---
    // Cria um nome único usando a combinação de hash MD5 do tempo atual e um ID único para evitar colisões
    $photo_filename = md5(time() . uniqid()) . '.' . $extension; 
    
    $destination_path = $upload_dir . $photo_filename;

    // --- 3. Salvar o arquivo na pasta /uploads ---
    if (!move_uploaded_file($file_tmp_name, $destination_path)) {
        // Se a movimentação falhar (ex: erro de permissão), defina como null para não salvar nome inválido
        $photo_filename = null; 
        // Em um ambiente de produção, logue este erro!
    }
}

// --- Coleta dos Dados do Formulário (Campos de Texto/Select) ---
// Coalescência null (??) para evitar "undefined index"
$customer_id = $_POST['customer_id'] ?? null;
$brand = $_POST['brand'] ?? null;
$model = $_POST['model'] ?? null;
$plate = $_POST['plate'] ?? null;
$year = $_POST['year'] ?? null;

// Validação básica
if (!$customer_id || !$brand || !$model || !$plate) {
    die("Erro: Dados obrigatórios do veículo (Cliente, Marca, Modelo, Placa) não foram preenchidos.");
}

// --- 4. Salvar apenas o nome do arquivo no banco de dados ---
try {
    // Uso de consultas preparadas (PDO) para evitar SQL Injection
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
        ':photo_filename' => $photo_filename // Salva o nome único ou NULL
    ]);

    // Redireciona para a listagem após sucesso
    header('Location: vehicles_index.php?status=created');
    exit;
    
} catch (PDOException $e) {
    // Em caso de erro do DB (ex: FK falhou, placa duplicada), apaga o arquivo recém-salvo
    if ($photo_filename && file_exists($destination_path)) {
        unlink($destination_path); 
    }
    die("Erro ao salvar veículo no banco de dados: " . $e->getMessage());
}
?>