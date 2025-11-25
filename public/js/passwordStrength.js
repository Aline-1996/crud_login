document.addEventListener('DOMContentLoaded', () => {
  function getPasswordStrength(val) {
    let strength = 0;
    if (val.length >= 6) strength++;
    if (/[A-Z]/.test(val) && /[0-9]/.test(val)) strength++;
    if (/[\W]/.test(val)) strength++;
    return strength;
  }

  function updatePasswordStrength(val, barSelector, textSelector) {
    const strength = getPasswordStrength(val);
    const bar = document.querySelector(barSelector);
    const text = document.querySelector(textSelector);
    if (!bar || !text) return;

    bar.classList.remove('strength-weak', 'strength-medium', 'strength-strong');

    if (strength <= 1) {
      bar.classList.add('strength-weak');
      text.textContent = 'Fraca';
    } else if (strength === 2) {
      bar.classList.add('strength-medium');
      text.textContent = 'Média';
    } else {
      bar.classList.add('strength-strong');
      text.textContent = 'Forte';
    }
  }

  function checkConfirmPassword(val) {
    const passwordVal = document.getElementById('password').value;
    const confirmBar = document.getElementById('confirmStrength');
    const confirmText = document.getElementById('confirmStrengthText');

    if (!val) {
      confirmBar.classList.remove('strength-weak', 'strength-medium', 'strength-strong');
      confirmText.textContent = '';
      return;
    }

    if (val !== passwordVal) {
      confirmBar.classList.remove('strength-medium', 'strength-strong');
      confirmBar.classList.add('strength-weak');
      confirmText.textContent = 'Não coincide';
    } else {
      updatePasswordStrength(val, '#confirmStrength', '#confirmStrengthText');
    }
  }

  const passwordInput = document.getElementById('password');
  const confirmInput = document.getElementById('confirm_password');
  const toggleButtons = document.querySelectorAll('.toggle-password');

  if (passwordInput) {
    passwordInput.addEventListener('input', () => {
      updatePasswordStrength(passwordInput.value, '#passwordStrength', '#passwordStrengthText');
      if (confirmInput && confirmInput.value) {
        checkConfirmPassword(confirmInput.value);
      }
    });
  }

  if (confirmInput) {
    confirmInput.addEventListener('input', () => {
      checkConfirmPassword(confirmInput.value);
    });
  }

  toggleButtons.forEach(button => {
    button.addEventListener('click', () => {
      const targetSelector = button.dataset.target;
      const input = document.querySelector(targetSelector);
      if (!input) return;

      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';

      const icon = button.querySelector('i');
      if (icon) {
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
      }
    });
  });
});
