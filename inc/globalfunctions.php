<?php

//**Remove todas as mensagens armazenadas em uma sessão **/
function clear_messages() {
    // CORRIGIDO: De 'menssagens' (dois 's') para 'mensagens' (um 's')
    if(isset($_SESSION['mensagens'])) {
        unset($_SESSION['mensagens']);
        unset($_SESSION['type']);
    }
}

/*Função para verificar o acesso e nivel de acesso*/
// Valor default alterado de null para um array vazio []
function requireAccess($roles = []) { 
    
    // 1. CHECA SE O USUÁRIO ESTÁ LOGADO
    if (!isset($_SESSION['user'])) {
        error_log("requireAccess: usuário não logado, redirecionando...");
        header('Location: login.php');
        exit; // Garante que o redirecionamento pare a execução
    }

    // 2. LÓGICA DE PERMISSÃO (MOVIDA PARA DENTRO DA FUNÇÃO)
    
    // Se $roles não foi passado ou é um array vazio, permite qualquer usuário logado
    if (empty($roles)) {
        return; // Acesso liberado para qualquer usuário logado
    }

    // Pega o nível de acesso do usuário (usa '' se não existir para evitar Notices)
    $userRole = $_SESSION['user']['access_level'] ?? '';

    // Se o nível do usuário não estiver na lista de papéis permitidos
    if (is_array($roles) && !in_array($userRole, $roles)) {
        // Redirecionamento e die para Acesso Negado
        header('Location: index.php'); // Redireciona para um local seguro
        die("Acesso negado!"); 
    }
    
    // Se chegou até aqui, o acesso é permitido
}