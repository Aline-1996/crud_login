<?php
require __DIR__ . '/../config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($mysqli->connect_error) { echo 'DB_CONN_ERR: '.$mysqli->connect_error; exit; }
$sql = "INSERT INTO vehicles (customer_id, brand, model, year, plate, color, created) VALUES (1,'DI','TEST',2021,'ZZZ0001','Azul',NOW())";
$res = $mysqli->query($sql);
if($res) echo 'INSERT_OK'; else echo 'INSERT_ERR: ' . $mysqli->error;
$mysqli->close();
