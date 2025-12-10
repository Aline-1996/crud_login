<?php 
require_once __DIR__ . '/../../init.php';

$service_orders = null;
$service_order = null;
$vehicles = null;

/* Listagem de Ordens de Serviço com Double JOIN */
function index() {
    global $service_orders;
    $database = open_database();
    
    try {
        // Double JOIN: service_orders -> vehicles -> customers
        $sql = "SELECT os.id, os.description, os.total_value, os.status, 
                       os.created, os.modified,
                       v.id as vehicle_id, v.brand, v.model, v.plate, v.year,
                       c.id as customer_id, c.name as customer_name, c.phone as customer_phone, c.cpf
                FROM service_orders os
                INNER JOIN vehicles v ON os.vehicle_id = v.id
                INNER JOIN customers c ON v.customer_id = c.id
                ORDER BY os.created DESC";
        
        $result = $database->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $service_orders = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $service_orders = [];
        }
    } catch (Exception $e) {
        $_SESSION['messages'] = "Erro ao listar ordens de serviço: " . $e->getMessage();
        $_SESSION['type'] = 'danger';
        $service_orders = [];
    }
    
    close_database($database);
}

/* Carregar lista de veículos para o formulário */
function loadVehicles() {
    global $vehicles;
    $database = open_database();
    
    try {
        $sql = "SELECT v.*, c.name as customer_name
                FROM vehicles v
                INNER JOIN customers c ON v.customer_id = c.id
                ORDER BY c.name, v.model";
        
        $result = $database->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $vehicles = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $vehicles = [];
        }
    } catch (Exception $e) {
        $_SESSION['messages'] = "Erro ao carregar veículos: " . $e->getMessage();
        $_SESSION['type'] = 'danger';
        $vehicles = [];
    }
    
    close_database($database);
}

/* Cadastro de Ordem de Serviço */
function add() {
    if (!empty($_POST['service_order'])) {
        $today = date_create('now', new DateTimeZone('America/Sao_Paulo'));
        $service_order = $_POST['service_order'];
        $service_order['created'] = $today->format("Y-m-d H:i:s");
        
        if (save('service_orders', $service_order)) {
            $_SESSION['messages'] = "Ordem de Serviço aberta com sucesso!";
            $_SESSION['type'] = 'success';
            header('location: index.php');
        } else {
            $_SESSION['messages'] = "Erro ao abrir ordem de serviço.";
            $_SESSION['type'] = 'danger';
        }
    }
}

/* Atualização/Edição de Ordem de Serviço */
function edit() {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        loadVehicles();
        
        if (isset($_POST['service_order'])) {
            $service_order = $_POST['service_order'];
            
            if (update('service_orders', $id, $service_order)) {
                $_SESSION['messages'] = "Ordem de Serviço atualizada com sucesso!";
                $_SESSION['type'] = 'success';
                header('location: index.php');
            } else {
                $_SESSION['messages'] = "Erro ao atualizar ordem de serviço.";
                $_SESSION['type'] = 'danger';
            }
        } else {
            global $service_order;
            $service_order = find('service_orders', $id);
        }
    } else {
        header('location: index.php');
    }
}

/* Exclusão de Ordem de Serviço */
function delete() {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        
        if (delete_record('service_orders', $id)) {
            $_SESSION['messages'] = "Ordem de Serviço deletada com sucesso!";
            $_SESSION['type'] = 'success';
        } else {
            $_SESSION['messages'] = "Erro ao deletar ordem de serviço.";
            $_SESSION['type'] = 'danger';
        }
        
        header('location: index.php');
    }
}

/* Visualizar detalhes de uma Ordem de Serviço */
function view($id) {
    global $service_order;
    $database = open_database();
    
    try {
        // Double JOIN para trazer todas as informações
        $sql = "SELECT os.*, 
                       v.brand, v.model, v.year, v.plate, v.color,
                       c.name as customer_name, c.cpf, c.phone
                FROM service_orders os
                INNER JOIN vehicles v ON os.vehicle_id = v.id
                INNER JOIN customers c ON v.customer_id = c.id
                WHERE os.id = $id";
        
        $result = $database->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $service_order = $result->fetch_assoc();
        }
    } catch (Exception $e) {
        $_SESSION['messages'] = "Erro ao visualizar ordem de serviço: " . $e->getMessage();
        $_SESSION['type'] = 'danger';
    }
    
    close_database($database);
}
?>
