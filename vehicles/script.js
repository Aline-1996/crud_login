// script.js
// Deve ser carregado APÓS firebase-config.js

// Verifica o estado de autenticação em tempo real em TODAS as páginas
firebase.auth().onAuthStateChanged(user => {
    // URL da página de login (auth.html)
    const authPage = 'auth.html';
    // URL da página atual
    const currentPage = window.location.pathname.split('/').pop();

    if (user) {
        // 1. USUÁRIO LOGADO
        // Se estiver logado, mas tentando acessar auth.html (login), redireciona para a página principal
        if (currentPage === authPage) {
            window.location.href = 'customers.html';
        }
        // Em outras páginas, o acesso é permitido e o user ID está disponível

    } else {
        // 2. USUÁRIO DESLOGADO
        // Se não estiver logado e NÃO estiver em auth.html, redireciona para a página de login
        if (currentPage !== authPage) {
            window.location.href = authPage;
        }
    }
});

// ===============================================
// FUNÇÃO LOGOUT (Chamada pelo botão "Sair")
// ===============================================

const logoutButton = document.getElementById('logout-button');

if (logoutButton) {
    logoutButton.addEventListener('click', async () => {
        try {
            await firebase.auth().signOut();
            // Após o logout, o onAuthStateChanged acima será disparado e redirecionará para auth.html
            console.log("Usuário deslogado com sucesso.");
        } catch (error) {
            console.error("Erro ao fazer logout:", error);
            alert("Erro ao sair: " + error.message);
        }
    });
}