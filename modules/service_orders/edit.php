<?php
require_once('functions.php');
edit();
?>

<?php include(HEADER_TEMPLATE); ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-edit"></i> Editar Ordem de Serviço</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </div>

    <?php if (!empty($_SESSION['messages'])) : ?>
        <div class="alert alert-<?php echo $_SESSION['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['messages']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['messages']); unset($_SESSION['type']); ?>
    <?php endif; ?>

    <?php if (!empty($service_order)) : ?>
        <form method="POST" class="needs-validation">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="vehicle_id" class="form-label">Veículo <span class="text-danger">*</span></label>
                    <select class="form-select" id="vehicle_id" name="service_order[vehicle_id]" required onchange="updateVehicleInfo()">
                        <option value="">-- Selecione um veículo --</option>
                        <?php if (!empty($vehicles)) : ?>
                            <?php foreach ($vehicles as $vehicle) : ?>
                                <option value="<?php echo $vehicle['id']; ?>" 
                                        data-customer="<?php echo htmlspecialchars($vehicle['customer_name']); ?>"
                                        data-brand="<?php echo htmlspecialchars($vehicle['brand']); ?>"
                                        data-model="<?php echo htmlspecialchars($vehicle['model']); ?>"
                                        data-plate="<?php echo htmlspecialchars($vehicle['plate']); ?>"
                                        data-year="<?php echo $vehicle['year']; ?>"
                                        <?php echo ($service_order['vehicle_id'] == $vehicle['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($vehicle['customer_name']); ?> - <?php echo htmlspecialchars($vehicle['brand']); ?> <?php echo htmlspecialchars($vehicle['model']); ?> (<?php echo strtoupper($vehicle['plate']); ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="invalid-feedback">Por favor, selecione um veículo.</div>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select" id="status" name="service_order[status]" required>
                        <option value="aberta" <?php echo ($service_order['status'] == 'aberta') ? 'selected' : ''; ?>>Aberta</option>
                        <option value="em_andamento" <?php echo ($service_order['status'] == 'em_andamento') ? 'selected' : ''; ?>>Em Andamento</option>
                        <option value="concluida" <?php echo ($service_order['status'] == 'concluida') ? 'selected' : ''; ?>>Concluída</option>
                        <option value="cancelada" <?php echo ($service_order['status'] == 'cancelada') ? 'selected' : ''; ?>>Cancelada</option>
                    </select>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Informações do Veículo</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Cliente:</strong><br>
                            <span id="customerInfo"><?php echo htmlspecialchars($service_order['customer_name']); ?></span>
                        </div>
                        <div class="col-md-3">
                            <strong>Marca/Modelo:</strong><br>
                            <span id="vehicleInfo"><?php echo htmlspecialchars($service_order['brand']); ?> <?php echo htmlspecialchars($service_order['model']); ?></span>
                        </div>
                        <div class="col-md-3">
                            <strong>Placa:</strong><br>
                            <span id="plateInfo"><?php echo strtoupper($service_order['plate']); ?></span>
                        </div>
                        <div class="col-md-3">
                            <strong>Ano:</strong><br>
                            <span id="yearInfo"><?php echo $service_order['year']; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Descrição do Serviço <span class="text-danger">*</span></label>
                <textarea class="form-control" id="description" name="service_order[description]" rows="6" required><?php echo htmlspecialchars($service_order['description']); ?></textarea>
                <div class="invalid-feedback">Por favor, descreva o serviço.</div>
            </div>

            <div class="mb-3">
                <label for="total_value" class="form-label">Valor Total (R$) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="total_value" name="service_order[total_value]" step="0.01" min="0" value="<?php echo $service_order['total_value']; ?>" required>
                <div class="invalid-feedback">Por favor, informe o valor.</div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Atualizar Ordem de Serviço
                </button>
            </div>
        </form>
    <?php else : ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> Ordem de Serviço não encontrada.
        </div>
    <?php endif; ?>
</div>

<script>
// Bootstrap form validation
(function () {
    'use strict';
    window.addEventListener('load', function () {
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Atualizar informações do veículo selecionado
function updateVehicleInfo() {
    const select = document.getElementById('vehicle_id');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        document.getElementById('customerInfo').textContent = option.dataset.customer;
        document.getElementById('vehicleInfo').textContent = option.dataset.brand + ' ' + option.dataset.model;
        document.getElementById('plateInfo').textContent = option.dataset.plate.toUpperCase();
        document.getElementById('yearInfo').textContent = option.dataset.year;
    }
}
</script>

<?php include(FOOTER_TEMPLATE); ?>
