<?php
require_once '../../conexao.php';
// C. Lógica: INNER JOIN para buscar dados do veículo e o Nome do Cliente
try {
    $sql = "
        SELECT 
            v.id, 
            v.brand, 
            v.model, 
            v.plate,
            v.photo_filename,
            c.name AS customer_name -- Nome do cliente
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
    die("Erro ao listar veículos: " . $e->getMessage());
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
    <a href="vehicle_create.php" class="btn btn-primary mb-3">Novo Veículo</a>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Foto (Passo D)</th>
                <th>Cliente (INNER JOIN)</th>
                <th>Marca/Modelo</th>
                <th>Placa</th>
                <th>Ações (Passo E.1)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vehicles as $vehicle): ?>
            <tr>
                <td>
                    <?php 
                    $photo = $vehicle['photo_filename'];
                    $image_path = 'uploads/' . $photo; 

                    // Lógica para tratar o caso "sem foto"
                    $image_url = (!empty($photo) && file_exists($image_path)) 
                                 ? $image_path 
                                 : 'images/sem_foto.png'; // Caminho para sua imagem padrão
                    ?>
                    <img src="<?php echo htmlspecialchars($image_url); ?>" 
                         alt="Foto do <?php echo htmlspecialchars($vehicle['model']); ?>" 
                         style="width: 50px; height: auto;">
                </td>
                
                <td><?php echo htmlspecialchars($vehicle['customer_name']); ?></td> 
                
                <td><?php echo htmlspecialchars($vehicle['brand'] . ' / ' . $vehicle['model']); ?></td>
                <td><?php echo htmlspecialchars($vehicle['plate']); ?></td>
                
                <td>
                    <a href="service_order_create.php?vehicle_id=<?php echo $vehicle['id']; ?>" 
                       class="btn btn-success btn-sm">Abrir OS</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
<?php
// Inclua o arquivo de conexão PDO
require_once 'conexao.php';

try {
    // A query com INNER JOIN para buscar os dados do veículo e o nome do cliente
    $sql = "SELECT
                V.id AS vehicle_id,
                V.brand,
                V.model,
                V.plate,
                V.year,
                V.photo_filename,
                C.name AS customer_name
            FROM
                vehicles V
            INNER JOIN
                customers C ON V.customer_id = C.id
            ORDER BY
                V.id DESC";

    $stmt = $pdo->query($sql);
    $vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao listar veículos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Veículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Veículos Cadastrados</h2>
    <a href="vehicle_create.php" class="btn btn-primary mb-3">Novo Veículo</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Marca/Modelo</th>
                <th>Placa</th>
                <th>Foto</th> <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vehicles as $vehicle): ?>
            <tr>
                <td><?php echo htmlspecialchars($vehicle['vehicle_id']); ?></td>
                
                <td><?php echo htmlspecialchars($vehicle['customer_name']); ?></td> 
                
                <td><?php echo htmlspecialchars($vehicle['brand']) . ' / ' . htmlspecialchars($vehicle['model']); ?></td>
                <td><?php echo htmlspecialchars($vehicle['plate']); ?></td>
                
                <td>...</td> 
                
                <td>
                    <a href="vehicle_edit.php?id=<?php echo $vehicle['vehicle_id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="vehicle_delete.php?id=<?php echo $vehicle['vehicle_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?');">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if (empty($vehicles)): ?>
        <div class="alert alert-info">Nenhum veículo cadastrado.</div>
    <?php endif; ?>
</div>
</body>

</html>
</html>