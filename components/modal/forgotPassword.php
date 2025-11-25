<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="forgotPasswordForm" method="post" action="<?php echo MODULES_URL; ?>users/forgot_password.php">
        <div class="modal-header">
          <h5 class="modal-title" id="forgotPasswordLabel">Recuperar Senha</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>

        <div class="modal-body">
          <!-- Etapa 1: Solicita e-mail -->
          <div id="step-email">
            <p>Informe seu e-mail cadastrado no sistema:</p>
            <div class="mb-3">
              <input type="email" name="email" id="forgotEmail" class="form-control" placeholder="Digite seu e-mail" required>
            </div>
          </div>

          <!-- Campo hidden para guardar email validado -->
          <input type="hidden" id="hiddenEmail" name="email" value="">

          <!-- Etapa 2: Nova senha (inicialmente oculto) -->
          <div id="step-password" style="display: none;">
            <div class="mb-3">
              <label for="password" class="form-label">Nova Senha</label>
              <div class="password-wrapper">
                <input type="password" id="password" name="password" class="form-control" />
                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password" aria-label="Mostrar senha">
                  <i class="fa fa-eye"></i>
                </button>
              </div>
              <div class="password-strength" id="passwordStrength"></div>
              <small id="passwordStrengthText" class="text-muted"></small>
            </div>

            <div class="mb-3">
              <label for="confirm_password" class="form-label">Confirmar Senha</label>
              <div class="password-wrapper">
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" />
                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#confirm_password" aria-label="Mostrar senha">
                  <i class="fa fa-eye"></i>
                </button>
              </div>
              <div class="password-strength" id="confirmStrength"></div>
              <small id="confirmStrengthText" class="text-muted"></small>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" id="btnSubmitForgot" class="btn btn-primary">Confirmar</button>
        </div>
      </form>
    </div>
  </div>
</div>
