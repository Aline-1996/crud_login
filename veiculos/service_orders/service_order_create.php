<?php
require_once '../../config.php'; 
require_once CONEXAO_PATH; 

try {
    // INNER JOIN para buscar dados do veículo e o Nome do Cliente
    $sql = "
        SELECT 
            v.id AS vehicle_id, 
            v.brand, 
            v.model, 
            v.plate,
            v.photo_filename,
            c.name AS customer_name 
        FROM 
            vehicles v
        INNER JOIN 
            customers c ON v.customer_id = c.id
        ORDER BY 
            c.name, v.brand
    ";

    $stmt = $pdo->query($sql);
    $vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao listar veículos: SQLSTATE[" . $e->getCode() . "]: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Veículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Lista de Veículos Cadastrados</h2>
    <a href="../../vehicle_create.php" class="btn btn-success mb-3">Novo Veículo</a> 
    
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Cliente (Dono)</th>
                <th>Marca/Modelo</th>
                <th>Placa</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vehicles as $vehicle): ?>
            <tr>
                <?php 
                // CORREÇÃO DE CAMINHO DE URL: Subindo 3 níveis para alcançar a pasta 'uploads/'
                $upload_base_url = '../../../uploads/'; 
                $no_photo_url = '../../../uploads/imag_civic.jpg';
                
                if (!empty($vehicle['photo_filename'])) {
                    $image_src = $upload_base_url . htmlspecialchars($vehicle['photo_filename']);
                } else {
                    $image_src = $no_photo_url;
                }
                ?>
                
                <td>
                    <img src="<?php echo $image_src; ?>" alt="Foto do Veículo" style="width: 80px; height: 50px; object-fit: cover; border-radius: 5px;">
                </td>
                
                <td><?php echo htmlspecialchars($vehicle['customer_name']); ?></td>
                
                <td><?php echo htmlspecialchars($vehicle['brand']) . ' / ' . htmlspecialchars($vehicle['model']); ?></td>
                
                <td><?php echo htmlspecialchars($vehicle['plate']); ?></td>
                
                <td>
                    <a href="../service_orders/service_order_create.php?vehicle_id=<?php echo $vehicle['vehicle_id']; ?>" class="btn btn-sm btn-info">Abrir OS</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($vehicles)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Nenhum veículo cadastrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>