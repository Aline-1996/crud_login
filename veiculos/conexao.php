<?php
// Configurações do Banco de Dados
$host = 'localhost';
$db   = 'sua_oficina'; // MUDAR: Nome do seu banco
$user = 'root';        // MUDAR: Seu usuário do MySQL
$pass = '';            // MUDAR: Sua senha do MySQL
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Em caso de falha de conexão, pare o script e exiba o erro.
     die("Erro de Conexão com o Banco de Dados: " . $e->getMessage());
}
?>