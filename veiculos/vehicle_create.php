<?php
require_once 'conexao.php'; // Garante a conexão PDO

// Lógica: SELECT * FROM customers para popular o SELECT
try {
    $stmt_customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC");
    $customers = $stmt_customers->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao carregar clientes: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Veículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Cadastro de Novo Veículo</h2>
    
    <form action="vehicle_process.php" method="POST" enctype="multipart/form-data">
        
        <div class="mb-3">
            <label for="customer_id" class="form-label">Cliente Proprietário:</label>
            <select id="customer_id" name="customer_id" class="form-select" required>
                <option value="">Selecione o Cliente</option>
                <?php
                // Populando o SELECT (Nome visível, ID no value)
                foreach ($customers as $customer) {
                    echo "<option value='{$customer['id']}'>" . htmlspecialchars($customer['name']) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="brand" class="form-label">Marca:</label>
                <input type="text" id="brand" name="brand" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="model" class="form-label">Modelo:</label>
                <input type="text" id="model" name="model" class="form-control" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="plate" class="form-label">Placa:</label>
                <input type="text" id="plate" name="plate" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="year" class="form-label">Ano:</label>
                <input type="number" id="year" name="year" class="form-control" min="1900" max="<?php echo date('Y') + 1; ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="car_photo" class="form-label">Foto do Carro:</label>
            <input type="file" id="car_photo" name="car_photo" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Salvar Veículo</button>
    </form>
</div>
</body>
</html>