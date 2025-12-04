<?php
$host = 'localhost';
$db   = 'sua_oficina'; // ⚠️ VERIFIQUE: Este nome deve ser o do seu banco de dados no phpMyAdmin
$user = 'root';        
$pass = '';           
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
     die("Erro de Conexão. Verifique o nome do banco de dados ou credenciais: " . $e->getMessage());
}
?>