<?php
require_once('functions.php');
loadCustomers();
edit();
?>

<?php include(HEADER_TEMPLATE); ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fa fa-edit"></i> Editar Veículo</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Voltar</a>
        </div>
    </div>

    <?php if (!empty($_SESSION['messages'])) : ?>
        <div class="alert alert-<?php echo $_SESSION['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['messages']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['messages']); unset($_SESSION['type']); ?>
    <?php endif; ?>

    <?php if (!empty($vehicle)) : ?>
    <form method="POST" enctype="multipart/form-data" class="needs-validation">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="customer_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                <select class="form-select" id="customer_id" name="vehicle[customer_id]" required>
                    <option value="">-- Selecione um cliente --</option>
                    <?php if (!empty($customers)) : ?>
                        <?php foreach ($customers as $c) : ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo ($c['id'] == $vehicle['customer_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['name']); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="brand" class="form-label">Marca</label>
                <input type="text" id="brand" name="vehicle[brand]" class="form-control" value="<?php echo htmlspecialchars($vehicle['brand'] ?? ''); ?>" />
            </div>

            <div class="col-md-6 mb-3">
                <label for="model" class="form-label">Modelo</label>
                <input type="text" id="model" name="vehicle[model]" class="form-control" value="<?php echo htmlspecialchars($vehicle['model'] ?? ''); ?>" />
            </div>

            <div class="col-md-2 mb-3">
                <label for="year" class="form-label">Ano</label>
                <input type="number" id="year" name="vehicle[year]" class="form-control" value="<?php echo htmlspecialchars($vehicle['year'] ?? ''); ?>" />
            </div>

            <div class="col-md-4 mb-3">
                <label for="plate" class="form-label">Placa</label>
                <input type="text" id="plate" name="vehicle[plate]" class="form-control" value="<?php echo htmlspecialchars($vehicle['plate'] ?? ''); ?>" />
            </div>

            <div class="col-md-6 mb-3">
                <label for="color" class="form-label">Cor</label>
                <input type="text" id="color" name="vehicle[color]" class="form-control" value="<?php echo htmlspecialchars($vehicle['color'] ?? ''); ?>" />
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Foto atual</label>
                <div class="mb-2">
                    <?php
                    $img = !empty($vehicle['photo']) ? BASEURL . 'public/uploads/' . $vehicle['photo'] : BASEURL . 'public/images/sem_foto.png';
                    ?>
                    <img id="currentPhoto" src="<?php echo $img; ?>" alt="Foto atual" style="max-width:200px;max-height:160px;object-fit:cover;border-radius:4px;" />
                </div>
                <label for="photo" class="form-label">Substituir foto (opcional)</label>
                <input type="file" id="photo" name="photo" accept="image/*" class="form-control" />
                <div class="mt-2">
                    <small class="text-muted">Selecione um arquivo para pré-visualizar; envie para substituir.</small>
                </div>
            </div>

        </div>

        <div class="mb-3 text-end">
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Salvar alterações</button>
        </div>
    </form>
    <?php else : ?>
        <div class="alert alert-warning">Veículo não encontrado.</div>
    <?php endif; ?>
</div>

<script>
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(evt) {
        const img = document.getElementById('currentPhoto');
        img.src = evt.target.result;
    };
    reader.readAsDataURL(file);
});
</script>

<?php include(FOOTER_TEMPLATE); ?>