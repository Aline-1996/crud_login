<?php
// 1. Inclui o arquivo que define a constante ROOT_PATH (2 níveis acima)
require_once '../../config.php';

// 2. Usa a constante para incluir a conexão (AGORA INFALÍVEL)
require_once CONEXAO_PATH;

try {
    // ... (restante do código SQL) ...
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
    die("Erro ao listar veículos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<tbody>
            <?php foreach ($vehicles as $vehicle): ?>
            <tr>
                <?php 
                // Usa a constante de URL para as imagens, corrigindo o problema do navegador
                $upload_base_url = UPLOADS_URL; 
                $no_photo_url = UPLOADS_URL . 'imag_civic.jpg'; // Se a imagem for nesta pasta
                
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
        </tbody>