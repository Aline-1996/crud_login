<?php
// Incluir config.php do projeto (raiz) — evita incluir o config.php local em /vehicles
require_once __DIR__ . '/../config.php';

// Agora HELPERS_PATH está definido a partir do config.php raiz
require_once(HELPERS_PATH);

// Inicia a sessão para garantir que ela existe
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destrói todas as variáveis de sessão
session_unset();

// Destrói a sessão
session_destroy();

// Redireciona para a tela de login (uso de header direto — função redirect() não existe)
header('Location: ' . BASEURL . 'login.php');
exit;
?>