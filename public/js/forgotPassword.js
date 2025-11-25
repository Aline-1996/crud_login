document.addEventListener('DOMContentLoaded', function() {
  const forgotForm = document.getElementById('forgotPasswordForm');
  if (!forgotForm) return;

  forgotForm.addEventListener('submit', function(e) {
    const stepEmail = document.getElementById('step-email');
    const stepPassword = document.getElementById('step-password');
    const btnSubmit = document.getElementById('btnSubmitForgot');

    // Usa getComputedStyle para garantir leitura correta do display
    const stepEmailStyle = window.getComputedStyle(stepEmail);
    if (stepEmailStyle.display !== 'none') {
      e.preventDefault();
      const email = document.getElementById('forgotEmail').value;

      fetch(FORGOT_PASSWORD_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ email: email, step: 'checkEmail' })
      })
      .then(response => {
        // Debug: log do status da resposta
        console.log('Response status:', response.status);
        return response.json();
      })
      .then(data => {
        console.log('Data recebida:', data); // Debug do conteúdo recebido
        if (data.status === 'success') {
          document.getElementById('hiddenEmail').value = email;
          stepEmail.style.display = 'none';
          stepPassword.style.display = 'block';
          btnSubmit.textContent = 'Redefinir Senha';

          // Adiciona required nos campos de senha somente agora
          document.getElementById('password').setAttribute('required', 'required');
          document.getElementById('confirm_password').setAttribute('required', 'required');
        } else {
          alert(data.message);
        }
      })
      .catch(() => alert('Erro ao comunicar com o servidor.'));
    }
  });
});
