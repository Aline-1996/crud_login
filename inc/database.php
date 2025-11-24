<?php

use Dba\Connection;

mysqli_report(MYSQLI_REPORT_STRICT);

/* Abre conexão com banco de dados */
/* Abre conexão com banco de dados */
function open_database() {
    try {
        // As constantes DB_HOST, DB_USER, etc., devem estar definidas em outro lugar
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
        if ($conn->connect_error) {
            throw new Exception("Erro de conexão: " . $conn->connect_error);
        }
        return $conn;
    } catch (Exception $e) { // Corrigido de T_CATCH para catch
        die($e->getMessage());
    }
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
            // Adicionado $table, FROM e espaços
            $sql = "SELECT * FROM " . $table . " WHERE id = " . $id; 
            $result = $database->query($sql);

            if ($result->num_rows > 0) {
                $found = $result->fetch_assoc();
            }
        } else {
            // Adicionado espaço
            $sql = "SELECT * FROM " . $table;
            $result = $database->query($sql);

            if ($result->num_rows > 0) {
                $found = $result->fetch_all(MYSQLI_ASSOC); // Recomenda-se MYSQLI_ASSOC
            }
        }
    } catch (Exception $e) {
        // ... (seu código de tratamento de erro)
    }

    close_database($database);
    return $found;
}
//* Pesquisa todos os registros de uma tabela */
function find_all($table) {
    // Removido o $
    return find($table);
}