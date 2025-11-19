<?php

use Dba\Connection;

mysqli_report(MYSQLI_REPORT_STRICT);

/* Abre conexão com banco de dados */
function open_database() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER,
        DB_PASSWORD, DB_NAME);
        if ($conn->connect_error) {
            throw new Exception("Erro de conexão:" . $conn->connect_error);
        }
    return $conn;
    } catch (Exception $e) {
        die($e->getMessage());
    }
/*Fecha conexão com o banco */
function close_database($conn) {
    try {
        mysqli_close($conn);
    } catch (Exception $e) {
        die($e->getMessage());
    }
}
/* pesquisa um registro pelo id em uma Tabela */
function find($table = null, $id = null) {
    $database = open_database();
    $found = null;

    try {
        if ($id) {
            $sql = "SELECT * FRON" . "WHERE id = " . $id;
            $result = $database->query($sql);

            if ($result->num_rows > 0) {
                $found = $result->fetch_assoc();
        }
    } else {
        $sql = "SELECT * FROM" . $table;
        $result = $database->query($sql);

        if ($result->num_rows > 0) {
            $found = $result->fetch_all(MYSQL_ASSOC);
    }


}
} catch (Exception $e) {
    $_SESSION['mensagens'] = $e->getMessage();
    $_SESSION['type'] = 'danger';
}
close_database($database);
return $found;
    }
//* Pesquisa todos os registros de uma tabela */
function find_all($table) {
    return $find($table);
}