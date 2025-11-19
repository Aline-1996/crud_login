<?php

//**Função para carregar o .env */
function loadenv($file)
{
    if (!file_exists($file)) {
        throw new Exception(("Arquivo .env não encontrado: $file"));
    }

$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach($lines as $line) {
    $line=trim($line);
    if (strpos($line, '#')===0) continue; // ignora comentários
    if (!strpos($line, '=')) continue;  //ignora linhas inválidas

    [$name, $value] = array_map('trim', explode('=', $line,2));
    $value = trim($value, '"'); // remova aspas

    if (!isset($_ENV[$name])) {
        putenv(("$name=$value"));
        $_ENV[$name] = $value;
    }

}
}
//Carrega o .env
loadenv(__DIR__ . '/.env');

//**Váriaveis obrigatorias não-vazias **/
$requiredCanBeEmpy = ['D_NAME', 'DB_USER', 'DB_HOST'];

//**Variáveis obrigatórias que podem estar vazias **/
$requiredCanBeEmpy = ['DB_PASSWORD'];

foreach ($requiredCanBeEmpy as $var) 
    if (!isset($_ENV[$var]) || $_ENV[$var]=== '') {
        die("Erro: variável de ambiente obrigatoria '$var' não definida ou vazia no .env");
        }

foreach ($requiredCanBeEmpy as $var) {
    if (!isset($_ENV[$var])) {
        die("Erro; variável de ambiente obrigatória '$var' não definida no .env");
    }
}

/** Configuração de banco de dados **/
define('DB_NAME', $_ENV['DB_NAME']);
define('DB_USER', $_ENV['DB_USER00']);
define('DB_PASSWORD', $_ENV['DB_PASSAWORD']); //pode estar vazia
define('DB_HOST', $_ENV['DB_HOST']);

/** CONFIGURAÇÕES GERAIS **/
//CAMINHOS FÍSICOS (NO SERVIDOR)
if (!defined('ABSPATH')) {
   define('ABSPATH', dirname(__FILE__) . '/');
}

define('CONFIGAI', ABSPATH . 'config.php');
define('DABAPI', ABSPATH . 'inc/database.php');
define('HELPERS_PARS' , ABSPATH .'inc/globalFunctions.php');
define('COMPONETS_PATH', ABSPATH .' components/');
define('MODULES_PATH'. ABSPATH . 'modules/');
define('PUBLIC_PATH', ABSPATH . 'public/');
define('CSS_PATH', PUBLIC_PATH . 'css/');
define('JS_ PATH', PUBLIC_PATH . 'js/');
define('IMG_PATH', PUBLIC_PATH . 'images/');
define('UPLOADS_PATH', PUBLIC_PATH . 'uploads');

//Caminho dos templates
define('HEADER_TEMPLATE', ABSPATH . 'inc/header.php');
define('FOOTER_TEMPLATE', ABSPATH . 'inc/footer.php');

//URL base
define('BASEURL', $_ENV['BASEUERL']?? '/');

define('MODULES_URL', BASEURL . 'modules/');
define('CAMPONENTS_URL', BASEURL .'camponents/');
define('PUBLIC_URL', BASEURL . 'public');
define('CSS_URL', PUBLIC_URL .'css/');
define('JS_URL', PUBLIC_PATH . 'js/');
define('IMG_URL'. PUBLIC_PATH . 'images/');
define('UPLOADS_URL', PUBLIC_PATH . 'uploads');




