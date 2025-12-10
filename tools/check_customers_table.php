<?php
require __DIR__ . '/../config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($mysqli->connect_error) { echo 'DB_CONN_ERR: ' . $mysqli->connect_error; exit(1); }
$res = $mysqli->query("SELECT COUNT(*) as cnt FROM customers"); if($res){$r=$res->fetch_assoc(); echo 'CUSTOMERS=' . $r['cnt'];} else { echo 'CUSTOMERS=?'; }
$mysqli->close();
