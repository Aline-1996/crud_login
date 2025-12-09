// auth.js
// Este código depende de 'firebase-config.js' (que define 'auth', 'db', etc.) estar carregado antes.

// Referências aos elementos do DOM
const authForm = document.getElementById('auth-form');
const authMessage = document.getElementById('auth-message');
const authModeInput = document.getElementById('auth-mode');
const submitButton = document.getElementById('submit-button');
const toggleModeLink = document.getElementById('toggle-mode-link');


// --- Funções de Utilidade ---

function showMessage(message, type = 'success') {
    authMessage.textContent = message;
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    authMessage.className = `alert ${alertClass} d-block`;
    authMessage.classList.remove('d-none');
}

function toggleMode() {
    const title = document.querySelector('.auth-container h1');
    const currentMode = authModeInput.value;
    
    if (currentMode === 'login') {
        authModeInput.value = 'register';
        submitButton.textContent = 'Criar Conta';
        toggleModeLink.innerHTML = 'Já tem uma conta? **Clique aqui para entrar.**';
        if (title) title.textContent = 'Registro de Novo Usuário';
    } else {
        authModeInput.value = 'login';
        submitButton.textContent = 'Entrar';
        toggleModeLink.innerHTML = 'Não tem uma conta? **Clique aqui para se registrar.**';
        if (title) title.textContent = 'Acesso ao Sistema';
    }
    authMessage.classList.add('d-none'); 
}

// --- Funções de Autenticação ---
        
async function handleAuth(email, password) {
    const mode = authModeInput.value;
    submitButton.disabled = true;
    submitButton.textContent = 'Aguarde...';
    authMessage.classList.add('d-none');

    try {
        if (mode === 'login') {
            // Usa o serviço 'auth' definido em firebase-config.js
            await auth.signInWithEmailAndPassword(email, password);
            showMessage('Login realizado com sucesso!', 'success');
        } else {
            // Usa o serviço 'auth' definido em firebase-config.js
            await auth.createUserWithEmailAndPassword(email, password);
            showMessage('Conta criada com sucesso! Redirecionando...', 'success');
        }

        // Redireciona para o módulo principal após sucesso
        setTimeout(() => {
            window.location.href = 'customers.html'; 
        }, 1500);

    } catch (error) {
        let errorMessage = 'Ocorreu um erro de autenticação.';
        
        switch (error.code) {
            case 'auth/user-not-found':
            case 'auth/wrong-password':
                errorMessage = 'Credenciais inválidas. Verifique seu email e senha.';
                break;
            case 'auth/email-already-in-use':
                errorMessage = 'Este email já está cadastrado.';
                break;
            case 'auth/invalid-email':
                errorMessage = 'O formato do email é inválido.';
                break;
            case 'auth/weak-password':
                errorMessage = 'A senha deve ter pelo menos 6 caracteres.';
                break;
            default:
                console.error("Firebase Auth Error:", error);
                // Usar a mensagem de erro do Firebase é útil para depuração
                errorMessage = `Erro: ${error.message.split('(')[0].trim()}`; 
        }
        
        showMessage(errorMessage, 'error');
    } finally {
        submitButton.disabled = false;
        submitButton.textContent = mode === 'login' ? 'Entrar' : 'Criar Conta';
    }
}

// --- Event Listeners ---

authForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    
    // Validação básica do lado do cliente
    if (!email || !password) {
        showMessage('Preencha todos os campos.', 'error');
        return;
    }
    
    handleAuth(email, password);
});

toggleModeLink.addEventListener('click', (e) => {
    e.preventDefault();
    toggleMode();
});


// Verifica o estado da autenticação ao carregar a página
// Usa a variável global 'auth' definida em firebase-config.js
auth.onAuthStateChanged((user) => { 
    if (user) {
        // Redireciona se o usuário já estiver logado
        window.location.href = 'customers.html'; 
    }
});