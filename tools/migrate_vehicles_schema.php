<?php
// Script seguro para backup e alteração do schema da tabela `vehicles`.
// Uso: php migrate_vehicles_schema.php
require __DIR__ . '/../config.php';
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($mysqli->connect_error) { echo "DB_CONN_ERR: " . $mysqli->connect_error . PHP_EOL; exit(1); }

$ts = date('Ymd_His');
$backupTable = "vehicles_backup_{$ts}";

echo "Criando backup em: {$backupTable}\n";
if (!$mysqli->query("CREATE TABLE {$backupTable} AS SELECT * FROM vehicles")) {
    echo "ERRO ao criar backup: " . $mysqli->error . PHP_EOL;
    $mysqli->close();
    exit(1);
}
echo "Backup criado com sucesso.\n";

// Helper: check if column exists
function columnExists($mysqli, $table, $column) {
    $sql = "SHOW COLUMNS FROM {$table} LIKE '{$column}'";
    $res = $mysqli->query($sql);
    return ($res && $res->num_rows > 0);
}

// 1) Renomear photo_filename -> photo
if (columnExists($mysqli, 'vehicles', 'photo_filename')) {
    echo "Renomeando coluna photo_filename -> photo...\n";
    if ($mysqli->query("ALTER TABLE vehicles CHANGE COLUMN photo_filename photo VARCHAR(255) NULL")) {
        echo "Renomeado com sucesso.\n";
    } else {
        echo "Falha ao renomear: " . $mysqli->error . PHP_EOL;
    }
} else {
    echo "Coluna photo_filename não encontrada — pulando rename.\n";
}

// 2) Aumentar model para VARCHAR(150) (se menor)
$res = $mysqli->query("SELECT CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '". $mysqli->real_escape_string(DB_NAME) ."' AND TABLE_NAME='vehicles' AND COLUMN_NAME='model'");
if ($res && $row = $res->fetch_assoc()) {
    $len = (int)$row['CHARACTER_MAXIMUM_LENGTH'];
    if ($len === 0) $len = null;
    if ($len === null || $len < 150) {
        echo "Ajustando coluna model para VARCHAR(150) NULL...\n";
        if ($mysqli->query("ALTER TABLE vehicles MODIFY COLUMN model VARCHAR(150) NULL")) {
            echo "Ajuste model realizado.\n";
        } else {
            echo "Falha ao ajustar model: " . $mysqli->error . PHP_EOL;
        }
    } else {
        echo "model já tem tamanho >= 150 ({$len}) — pulando.\n";
    }
} else {
    echo "Não foi possível obter info da coluna model — pulando.\n";
}

// 3) Ajustar plate para VARCHAR(10) se seguro
$res = $mysqli->query("SELECT MAX(CHAR_LENGTH(plate)) as maxlen FROM vehicles");
if ($res && $row = $res->fetch_assoc()) {
    $maxlen = (int)$row['maxlen'];
    echo "Comprimento máximo atual da placa: {$maxlen}\n";
    if ($maxlen > 10) {
        echo "Algumas placas têm mais de 10 caracteres — NÃO modificarei automaticamente. Remova/ajuste manualmente.\n";
    } else {
        echo "Ajustando column plate para VARCHAR(10) NOT NULL...\n";
        if ($mysqli->query("ALTER TABLE vehicles MODIFY COLUMN plate VARCHAR(10) NOT NULL")) {
            echo "plate ajustada.\n";
        } else {
            echo "Falha ao ajustar plate: " . $mysqli->error . PHP_EOL;
        }
    }
} else {
    echo "Não foi possível determinar tamanho máximo da coluna plate.\n";
}

// 4) Adicionar created/modified quando ausentes
if (!columnExists($mysqli, 'vehicles', 'created')) {
    echo "Adicionando coluna created...\n";
    if ($mysqli->query("ALTER TABLE vehicles ADD COLUMN created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP")) {
        echo "created adicionada.\n";
    } else {
        echo "Falha ao adicionar created: " . $mysqli->error . PHP_EOL;
    }
} else {
    echo "created já existe — pulando.\n";
}

if (!columnExists($mysqli, 'vehicles', 'modified')) {
    echo "Adicionando coluna modified...\n";
    if ($mysqli->query("ALTER TABLE vehicles ADD COLUMN modified TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP")) {
        echo "modified adicionada.\n";
    } else {
        echo "Falha ao adicionar modified: " . $mysqli->error . PHP_EOL;
    }
} else {
    echo "modified já existe — pulando.\n";
}

// 5) Tentar adicionar UNIQUE na plate se não existirem duplicatas
$res = $mysqli->query("SELECT plate, COUNT(*) as cnt FROM vehicles GROUP BY plate HAVING COUNT(*) > 1");
$dupes = [];
if ($res) {
    while ($r = $res->fetch_assoc()) { $dupes[] = $r; }
}
if (!empty($dupes)) {
    echo "Encontradas placas duplicadas — não criarei índice UNIQUE. Lista de duplicatas:\n";
    foreach ($dupes as $d) { echo "  {$d['plate']} -> {$d['cnt']}\n"; }
} else {
    echo "Sem duplicatas encontradas — criando índice UNIQUE na plate...\n";
    if ($mysqli->query("ALTER TABLE vehicles ADD UNIQUE KEY uniq_plate (plate)")) {
        echo "Índice UNIQUE criado com sucesso.\n";
    } else {
        echo "Falha ao criar índice UNIQUE: " . $mysqli->error . PHP_EOL;
    }
}

echo "Migração concluída.\n";
$mysqli->close();

?>
