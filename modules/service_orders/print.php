<?php
require_once('functions.php');

// Capturar ID da ordem de serviço
$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['messages'] = "Ordem de serviço não encontrada!";
    $_SESSION['type'] = 'danger';
    header("Location: index.php");
    exit;
}

// Obter dados da ordem de serviço com Double JOIN
$database = open_database();
try {
    $sql = "SELECT os.id, os.description, os.total_value, os.status, 
                   os.created, os.modified,
                   v.id as vehicle_id, v.brand, v.model, v.plate, v.year, v.color,
                   c.id as customer_id, c.name as customer_name, c.phone as customer_phone, 
                   c.cpf, c.email, c.address, c.neighborhood, c.city, c.state, c.zip_code
            FROM service_orders os
            INNER JOIN vehicles v ON os.vehicle_id = v.id
            INNER JOIN customers c ON v.customer_id = c.id
            WHERE os.id = $id";
    
    $result = $database->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $order = $result->fetch_assoc();
    } else {
        $_SESSION['messages'] = "Ordem de serviço não encontrada!";
        $_SESSION['type'] = 'danger';
        close_database($database);
        header("Location: index.php");
        exit;
    }
} catch (Exception $e) {
    $_SESSION['messages'] = "Erro ao carregar ordem de serviço: " . $e->getMessage();
    $_SESSION['type'] = 'danger';
    close_database($database);
    header("Location: index.php");
    exit;
}
close_database($database);

// Formatar datas
$created_date = new DateTime($order['created']);
$created_formatted = $created_date->format('d/m/Y H:i:s');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordem de Serviço #<?php echo $order['id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 20px;
            }
            .page-break {
                page-break-after: always;
            }
        }
        
        .badge-status {
            font-size: 0.95rem;
            padding: 0.5rem 1rem;
        }
        
        .info-box {
            border: 1px solid #dee2e6;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            background-color: #f8f9fa;
        }
        
        .label-field {
            font-weight: 600;
            color: #333;
            margin-top: 0.5rem;
        }
        
        .value-field {
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .section-title {
            background-color: #e9ecef;
            border-left: 4px solid #0d6efd;
            padding: 0.75rem;
            margin: 1.5rem 0 1rem 0;
            font-weight: 600;
        }
        
        .divider {
            border-top: 2px solid #0d6efd;
            margin: 2rem 0;
        }
        
        .header-title {
            color: #0d6efd;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 0.5rem;
        }
        
        table.table-data {
            margin: 1.5rem 0;
            border-collapse: collapse;
        }
        
        table.table-data th {
            background-color: #0d6efd;
            color: white;
            padding: 0.75rem;
            text-align: left;
            border: 1px solid #0d6efd;
        }
        
        table.table-data td {
            padding: 0.75rem;
            border: 1px solid #dee2e6;
        }
        
        .total-section {
            background-color: #f8f9fa;
            border: 2px solid #0d6efd;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin: 2rem 0;
        }
        
        .total-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <!-- Botões de ação -->
        <div class="no-print mb-4">
            <a href="javascript:window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Imprimir / Salvar como PDF
            </a>
            <a href="view.php?id=<?php echo $order['id']; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>

        <!-- Cabeçalho da Ordem -->
        <div class="text-center mb-4">
            <h1 class="header-title">ORDEM DE SERVIÇO</h1>
            <h3 class="text-muted">Nº <?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h3>
        </div>

        <!-- Status e Data -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="info-box">
                    <div class="label-field">Status da Ordem:</div>
                    <div class="value-field">
                        <?php 
                        $statusColor = [
                            'aberta' => 'primary',
                            'em_andamento' => 'warning',
                            'concluida' => 'success',
                            'cancelada' => 'danger'
                        ];
                        $statusLabel = [
                            'aberta' => 'Aberta',
                            'em_andamento' => 'Em Andamento',
                            'concluida' => 'Concluída',
                            'cancelada' => 'Cancelada'
                        ];
                        $status = $order['status'] ?? 'aberta';
                        ?>
                        <span class="badge badge-status bg-<?php echo $statusColor[$status] ?? 'secondary'; ?>">
                            <?php echo $statusLabel[$status] ?? ucfirst(str_replace('_', ' ', $status)); ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box">
                    <div class="label-field">Data de Abertura:</div>
                    <div class="value-field"><?php echo $created_formatted; ?></div>
                </div>
            </div>
        </div>

        <!-- Dados do Cliente -->
        <div class="section-title"><i class="fas fa-user"></i> Dados do Cliente</div>
        <div class="row">
            <div class="col-md-6">
                <div class="info-box">
                    <div class="label-field">Nome:</div>
                    <div class="value-field"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                    
                    <div class="label-field">CPF:</div>
                    <div class="value-field"><?php echo htmlspecialchars($order['cpf']); ?></div>
                    
                    <div class="label-field">Email:</div>
                    <div class="value-field"><?php echo htmlspecialchars($order['email']); ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box">
                    <div class="label-field">Telefone:</div>
                    <div class="value-field"><?php echo htmlspecialchars($order['phone'] ?? $order['customer_phone']); ?></div>
                    
                    <div class="label-field">Endereço:</div>
                    <div class="value-field">
                        <?php echo htmlspecialchars($order['address'] ?? '-'); ?>, 
                        <?php echo htmlspecialchars($order['neighborhood'] ?? '-'); ?><br>
                        <?php echo htmlspecialchars($order['city'] ?? '-'); ?> - 
                        <?php echo htmlspecialchars($order['state'] ?? '-'); ?> - 
                        <?php echo htmlspecialchars($order['zip_code'] ?? '-'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dados do Veículo -->
        <div class="section-title"><i class="fas fa-car"></i> Dados do Veículo</div>
        <div class="row">
            <div class="col-md-6">
                <div class="info-box">
                    <div class="label-field">Placa:</div>
                    <div class="value-field"><strong><?php echo strtoupper(htmlspecialchars($order['plate'])); ?></strong></div>
                    
                    <div class="label-field">Marca:</div>
                    <div class="value-field"><?php echo htmlspecialchars($order['brand']); ?></div>
                    
                    <div class="label-field">Modelo:</div>
                    <div class="value-field"><?php echo htmlspecialchars($order['model']); ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box">
                    <div class="label-field">Ano:</div>
                    <div class="value-field"><?php echo $order['year']; ?></div>
                    
                    <div class="label-field">Cor:</div>
                    <div class="value-field"><?php echo htmlspecialchars($order['color'] ?? '-'); ?></div>
                </div>
            </div>
        </div>

        <!-- Descrição do Serviço -->
        <div class="section-title"><i class="fas fa-wrench"></i> Descrição do Serviço</div>
        <div class="info-box">
            <div class="value-field" style="white-space: pre-wrap; line-height: 1.6;">
                <?php echo nl2br(htmlspecialchars($order['description'])); ?>
            </div>
        </div>

        <!-- Total -->
        <div class="total-section">
            <div class="row">
                <div class="col-md-6">
                    <span class="label-field">VALOR TOTAL DO SERVIÇO:</span>
                </div>
                <div class="col-md-6 text-end">
                    <span class="total-value">
                        R$ <?php echo number_format($order['total_value'], 2, ',', '.'); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Assinatura -->
        <div class="divider"></div>
        <div class="row mt-5">
            <div class="col-md-6 text-center">
                <div style="border-top: 2px solid #333; padding-top: 1rem; height: 80px;"></div>
                <p class="small">Assinatura do Cliente</p>
            </div>
            <div class="col-md-6 text-center">
                <div style="border-top: 2px solid #333; padding-top: 1rem; height: 80px;"></div>
                <p class="small">Assinatura do Responsável</p>
            </div>
        </div>

        <!-- Rodapé -->
        <div class="mt-5 pt-4 border-top text-center text-muted small">
            <p>Documento gerado em: <?php echo date('d/m/Y H:i:s'); ?></p>
            <p>Sistema de Gestão de Oficina Mecânica</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
