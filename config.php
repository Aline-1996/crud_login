<?php
 
/** Função para carregar o .env **/
function loadEnv($file)
{
    if (!file_exists($file)) {
        throw new Exception("Arquivo .env não encontrado: $file");
    }
 
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
 
    foreach ($lines as $line) {
        $line = trim($line);
        if (strpos($line, '#') === 0) continue; // ignora comentários
        if (!strpos($line, '=')) continue;      // ignora linhas inválidas
 
        [$name, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, '"'); // remove aspas
 
        if (!isset($_ENV[$name])) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
        }
    }
}
 
// Carrega o .env
loadEnv(__DIR__ . '/.env');
 
/** Variáveis obrigatórias não-vazias **/
$requiredNonEmpty = ['DB_NAME', 'DB_USER', 'DB_HOST'];
 
/** Variáveis obrigatórias que podem estar vazias **/
$requiredCanBeEmpty = ['DB_PASSWORD'];
 
foreach ($requiredNonEmpty as $var) {
    if (!isset($_ENV[$var]) || $_ENV[$var] === '') {
        die("Erro: variável de ambiente obrigatória '$var' não definida ou vazia no .env");
    }
}
 
foreach ($requiredCanBeEmpty as $var) {
    if (!isset($_ENV[$var])) {
        die("Erro: variável de ambiente obrigatória '$var' não definida no .env");
    }
}
 
/** CONFIGURAÇÕES DE BANCO DE DADOS **/
define('DB_NAME', $_ENV['DB_NAME']);
define('DB_USER', $_ENV['DB_USER']);
define('DB_PASSWORD', $_ENV['DB_PASSWORD']); // pode estar vazia
define('DB_HOST', $_ENV['DB_HOST']);
 
/** CONFIGURAÇÕES GERAIS **/
// Caminhos físicos (no servidor)
if (!defined('ABSPATH')) {
    define('ABSPATH', dirname(__FILE__) . '/');
}
 
define('CONFIGAPI', ABSPATH . 'config.php');
define('DBAPI', ABSPATH . 'inc/database.php');
define('HELPERS_PATH', ABSPATH . 'inc/globalFunctions.php');
define('COMPONENTS_PATH', ABSPATH . 'components/');
define('MODULES_PATH', ABSPATH . 'modules/');
define('PUBLIC_PATH', ABSPATH . 'public/');
define('CSS_PATH', PUBLIC_PATH . 'css/');
define('JS_PATH', PUBLIC_PATH . 'js/');
define('IMG_PATH', PUBLIC_PATH . 'images/');
define('UPLOADS_PATH', PUBLIC_PATH . 'uploads/');
 
// Caminhos dos templates
define('HEADER_TEMPLATE', ABSPATH . 'inc/header.php');
define('FOOTER_TEMPLATE', ABSPATH . 'inc/footer.php');
 
// URL base
define('BASEURL', $_ENV['BASEURL'] ?? '/');
 
define('MODULES_URL', BASEURL . 'modules/');
define('COMPONENTS_URL', BASEURL . 'components/');
define('PUBLIC_URL', BASEURL . 'public/');
define('CSS_URL', PUBLIC_URL . 'css/');
define('JS_URL', PUBLIC_URL . 'js/');
define('IMG_URL', PUBLIC_URL . 'images/');
define('UPLOADS_URL', PUBLIC_URL . 'uploads/');