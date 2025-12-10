<?php
require_once('functions.php');
view();
?>

<?php include(HEADER_TEMPLATE); ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fa fa-car"></i> Visualizar Veículo</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Voltar</a>
            <a href="edit.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-warning"><i class="fa fa-edit"></i> Editar</a>
        </div>
    </div>

    <?php if (!empty($vehicle)) : ?>
        <div class="card mb-3">
            <div class="row g-0">
                <div class="col-md-4 text-center p-3">
                    <?php
                    $img = !empty($vehicle['photo']) ? BASEURL . 'public/uploads/' . $vehicle['photo'] : BASEURL . 'public/images/sem_foto.png';
                    ?>
                    <img src="<?php echo $img; ?>" class="img-fluid rounded" alt="Foto do veículo" style="max-height:320px;object-fit:cover;" />
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h5>
                        <p class="card-text"><strong>Placa:</strong> <?php echo strtoupper(htmlspecialchars($vehicle['plate'])); ?></p>
                        <p class="card-text"><strong>Ano:</strong> <?php echo htmlspecialchars($vehicle['year']); ?></p>
                        <p class="card-text"><strong>Cor:</strong> <?php echo htmlspecialchars($vehicle['color']); ?></p>
                        <p class="card-text"><strong>Cliente ID:</strong> <?php echo htmlspecialchars($vehicle['customer_id']); ?></p>
                        <div class="mt-3">
                            <a href="<?php echo $img; ?>" class="btn btn-outline-primary me-2" target="_blank">Abrir imagem</a>
                            <a href="<?php echo $img; ?>" class="btn btn-primary" download>Download</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else : ?>
        <div class="alert alert-warning">Veículo não encontrado.</div>
    <?php endif; ?>
</div>

<?php include(FOOTER_TEMPLATE); ?>