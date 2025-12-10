<?php
require __DIR__ . '/../init.php';

// Buscar um customer existente
$customers = find_all('customers');
if (empty($customers)) {
    echo "NO_CUSTOMER"; exit;
}
$cid = $customers[0]['id'];

$vehicle = [
    'customer_id' => $cid,
    'brand' => 'TestBrand',
    'model' => 'ModelX',
    'year' => 2020,
    'plate' => 'TST1234',
    'color' => 'Preto',
    'created' => date('Y-m-d H:i:s')
];

// Limpar mensagens
unset($_SESSION['messages']); unset($_SESSION['type']);

save('vehicles', $vehicle);

echo 'MSG:' . ($_SESSION['messages'] ?? '');
echo "\nTYPE:" . ($_SESSION['type'] ?? '');
