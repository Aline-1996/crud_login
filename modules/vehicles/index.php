<?php
require_once('functions.php');
index();
?>

<?php include(HEADER_TEMPLATE); ?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fa fa-car"></i> Veículos</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Novo Veículo</a>
        </div>
    </div>

    <?php if (!empty($vehicles)) : ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Cliente</th>
                        <th>Marca / Modelo</th>
                        <th>Placa</th>
                        <th>Ano</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vehicles as $v) : ?>
                        <tr>
                            <td>
                                <?php
                                $img = !empty($v['photo']) ? BASEURL . 'public/uploads/' . $v['photo'] : BASEURL . 'public/images/sem_foto.png';
                                ?>
                                <a href="#" class="vehicle-image-link" data-img="<?php echo $img; ?>">
                                    <img src="<?php echo $img; ?>" alt="foto" style="width:80px;height:auto;object-fit:cover;border-radius:4px;" />
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($v['customer_id']); ?></td>
                            <td><strong><?php echo htmlspecialchars($v['brand']); ?> <?php echo htmlspecialchars($v['model']); ?></strong></td>
                            <td><?php echo strtoupper(htmlspecialchars($v['plate'])); ?></td>
                            <td><?php echo htmlspecialchars($v['year']); ?></td>
                            <td class="text-end">
                                <a href="view.php?id=<?php echo $v['id']; ?>" class="btn btn-sm btn-outline-info"><i class="fa fa-eye"></i></a>
                                <a href="edit.php?id=<?php echo $v['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="fa fa-edit"></i></a>
                                <a href="delete.php?id=<?php echo $v['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza?')"><i class="fa fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else : ?>
        <div class="alert alert-info">Nenhum veículo cadastrado.</div>
    <?php endif; ?>
</div>

<?php include(FOOTER_TEMPLATE); ?>

<!-- Modal para visualização da imagem -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="Imagem" style="width:100%;height:auto;object-fit:contain;" />
            </div>
            <div class="modal-footer">
                <a id="downloadLink" href="#" class="btn btn-primary" download>Download</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.vehicle-image-link').forEach(function(el){
        el.addEventListener('click', function(e){
                e.preventDefault();
                var img = this.getAttribute('data-img');
                document.getElementById('modalImage').src = img;
                document.getElementById('downloadLink').href = img;
                var modal = new bootstrap.Modal(document.getElementById('imageModal'));
                modal.show();
        });
});
</script>
