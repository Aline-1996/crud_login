<?php
// Carrega inicialização do projeto (define BASEURL, inicia sessão, etc.)
require_once __DIR__ . '/init.php';

// Limpa variáveis de sessão e destrói a sessão
session_unset();
session_destroy();

// Redireciona para a página de login usando BASEURL definido no config
header('Location: ' . BASEURL . 'login.php');
exit;
?>