<?php
require __DIR__ . '/../config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($mysqli->connect_error) { echo 'DB_CONN_ERR: '.$mysqli->connect_error; exit(1); }
// Use um customer_id existente (pegar o primeiro)
$res = $mysqli->query("SELECT id FROM customers LIMIT 1");
if (!$res || $res->num_rows == 0) { echo 'NO_CUSTOMER'; exit(1); }
$row = $res->fetch_assoc(); $cid = $row['id'];
$sql = "INSERT INTO vehicles (customer_id, brand, model, plate, color, year, photo) VALUES ({$cid}, 'DI','TEST','ZZZ0001','Azul',2021, NULL)";
if ($mysqli->query($sql)) echo 'INSERT_OK'; else echo 'INSERT_ERR: ' . $mysqli->error;
$mysqli->close();
