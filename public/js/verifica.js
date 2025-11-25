document.addEventListener('DOMContentLoaded', () => {
  // ---------------------------
  // Validação de campos
  // ---------------------------

  const loginButton = document.getElementById("loginButton");
  const requiredInputs = document.querySelectorAll("[required]");

  function validarCampo(input) {
    if (input.value.trim() === "") {
      input.setAttribute("placeholder", "Este campo é obrigatório.");
      input.classList.add("error");
      input.style.borderColor = "red";
      input.style.borderWidth = "2px";
      return false;
    } else {
      limparErro(input);
      return true;
    }
  }

  function limparErro(input) {
    input.classList.remove("error");
    input.style.borderColor = "#ccc";
    input.style.borderWidth = "1px";
    input.setAttribute("placeholder", input.dataset.placeholder || " ");
  }

  function validarTodosCampos() {
    let isValid = true;
    requiredInputs.forEach((input) => {
      if (!validarCampo(input)) isValid = false;
    });
    return isValid;
  }

  requiredInputs.forEach((input) => {
    input.dataset.placeholder = input.placeholder;
    input.addEventListener("blur", () => validarCampo(input));
    input.addEventListener("input", () => limparErro(input));
  });

  if (loginButton) {
    loginButton.addEventListener("click", () => {
      if (validarTodosCampos()) {
        alert("Login efetuado com sucesso!");
      }
    });
  }
});
