<?php
require __DIR__ . '/../config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($mysqli->connect_error) {
    echo 'DB_CONN_ERR: ' . $mysqli->connect_error;
    exit(1);
}
$res = $mysqli->query("SHOW TABLES LIKE 'vehicles'");
if ($res && $res->num_rows > 0) {
    $r = $mysqli->query("SELECT COUNT(*) as cnt FROM vehicles");
    $row = $r->fetch_assoc();
    echo 'TABLE_EXISTS rows=' . $row['cnt'];
} else {
    echo 'TABLE_MISSING';
}
$mysqli->close();
