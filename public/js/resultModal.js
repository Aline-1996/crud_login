document.addEventListener('DOMContentLoaded', function() {
  const body = document.body;
  const message = body.dataset.message || '';
  const type = body.dataset.type || 'info';
  const redirect = body.dataset.redirect || null;

  if (!message) return;

  const modalTitle = document.getElementById('modalTitle');
  const modalMessage = document.getElementById('modalMessage');
  const modalOkBtn = document.getElementById('modalOkBtn');
  const modalElement = document.getElementById('resultModal');

  modalTitle.innerText = type === 'success' ? 'Sucesso' : 'Erro';
  modalMessage.innerText = message;
  modalMessage.className = `alert alert-${type}`;

  // Cria instância do modal Bootstrap 5
  const bootstrapModal = new bootstrap.Modal(modalElement);

  // Mostra o modal
  bootstrapModal.show();

  // Redireciona ao clicar no OK se houver redirect
  modalOkBtn.addEventListener('click', function() {
    if (redirect) {
      window.location.href = redirect;
    }
  });
});
