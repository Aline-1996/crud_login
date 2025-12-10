<?php
require_once('functions.php');
loadCustomers();
add();
?>

<?php include(HEADER_TEMPLATE); ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fa fa-plus-circle"></i> Cadastrar Veículo</h2>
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

    <form method="POST" enctype="multipart/form-data" class="needs-validation">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="customer_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                <select class="form-select" id="customer_id" name="vehicle[customer_id]" required>
                    <option value="">-- Selecione um cliente --</option>
                    <?php if (!empty($customers)) : ?>
                        <?php foreach ($customers as $c) : ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="brand" class="form-label">Marca</label>
                <input type="text" id="brand" name="vehicle[brand]" class="form-control" />
            </div>

            <div class="col-md-6 mb-3">
                <label for="model" class="form-label">Modelo</label>
                <input type="text" id="model" name="vehicle[model]" class="form-control" />
            </div>

            <div class="col-md-2 mb-3">
                <label for="year" class="form-label">Ano</label>
                <input type="number" id="year" name="vehicle[year]" class="form-control" />
            </div>

            <div class="col-md-4 mb-3">
                <label for="plate" class="form-label">Placa</label>
                <input type="text" id="plate" name="vehicle[plate]" class="form-control" />
            </div>

            <div class="col-md-6 mb-3">
                <label for="color" class="form-label">Cor</label>
                <input type="text" id="color" name="vehicle[color]" class="form-control" />
            </div>

            <div class="col-md-6 mb-3">
                <label for="photo" class="form-label">Foto (opcional)</label>
                <input type="file" id="photo" name="photo" accept="image/*" class="form-control" />
            </div>

        </div>

        <div class="mb-3 text-end">
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </form>
</div>

<?php include(FOOTER_TEMPLATE); ?>
