<?php
require __DIR__ . '/../config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($mysqli->connect_error) { echo 'DB_CONN_ERR: ' . $mysqli->connect_error; exit(1); }
$res = $mysqli->query("SHOW COLUMNS FROM vehicles");
if($res){ while($row = $res->fetch_assoc()){ echo $row['Field'] . ' - ' . $row['Type'] . "\n"; } } else { echo 'NO_TABLE: ' . $mysqli->error; }
$mysqli->close();
