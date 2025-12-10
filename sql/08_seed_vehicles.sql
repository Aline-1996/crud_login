-- ============================================
-- DADOS DE TESTE PARA MÓDULO DE OFICINA
-- ============================================
-- Insira clientes de teste para facilitar testes
-- Do módulo de veículos e ordens de serviço

-- IMPORTANTE: Execute sql/07_vehicles_table.sql ANTES deste arquivo

-- ============================================
-- DADOS DE TESTE - VEÍCULOS
-- ============================================

INSERT INTO `vehicles` (
    `customer_id`,
    `brand`,
    `model`,
    `year`,
    `plate`,
    `color`,
    `photo`,
    `created`,
    `modified`
) VALUES
-- Assumindo que existem clientes com ID 1, 2, 3, etc...
-- Ajuste os customer_id conforme os IDs reais do seu banco
(1, 'Honda', 'Civic', 2020, 'ABC-1234', 'Preto', NULL, NOW(), NOW()),
(1, 'Honda', 'Fit', 2019, 'DEF-5678', 'Branco', NULL, NOW(), NOW()),
(2, 'Toyota', 'Corolla', 2021, 'GHI-9012', 'Prata', NULL, NOW(), NOW()),
(2, 'Toyota', 'Hilux', 2018, 'JKL-3456', 'Cinza', NULL, NOW(), NOW()),
(3, 'Ford', 'Fiesta', 2022, 'MNO-7890', 'Vermelho', NULL, NOW(), NOW()),
(3, 'Ford', 'Focus', 2020, 'PQR-2345', 'Azul', NULL, NOW(), NOW());

-- ============================================
-- DADOS DE TESTE - ORDENS DE SERVIÇO
-- ============================================

INSERT INTO `service_orders` (
    `vehicle_id`,
    `description`,
    `total_value`,
    `status`,
    `created`,
    `modified`
) VALUES
-- Assumindo que existem veículos com ID 1, 2, 3, etc...
(1, 'Manutenção preventiva: Troca de óleo, filtro e revisão geral do motor.', 250.00, 'concluida', NOW(), NOW()),
(1, 'Reparo do ar condicionado. Sistema apresentava mau funcionamento.', 480.00, 'em_andamento', NOW(), NOW()),
(2, 'Alinhamento e balanceamento de rodas. Veículo estava desalinhado.', 150.00, 'aberta', NOW(), NOW()),
(3, 'Revisão completa: Óleo, filtros, pastilhas de freio e correia.', 520.00, 'concluida', NOW(), NOW()),
(3, 'Reparo de suspensão dianteira. Barulhos ao passar por buracos.', 680.00, 'em_andamento', NOW(), NOW()),
(4, 'Troca de pneus. Pneus gastos em 90% da vida útil.', 890.00, 'aberta', NOW(), NOW()),
(5, 'Reparo de vidro elétrico do lado do motorista.', 320.00, 'cancelada', NOW(), NOW()),
(6, 'Pintura de retoque na lateral esquerda. Pequeno arranhão.', 450.00, 'aberta', NOW(), NOW());

-- ============================================
-- REFERÊNCIA DE CLIENTES
-- ============================================
-- Para descobrir os IDs dos clientes, execute:
-- SELECT id, name, cpf FROM customers;

-- Então ajuste os customer_id acima conforme necessário.

-- ============================================
-- VERIFICAÇÃO DOS DADOS
-- ============================================
-- Para verificar os dados inseridos, execute:
-- SELECT * FROM vehicles;
-- SELECT * FROM service_orders;

-- Para relatório completo (Double JOIN):
-- SELECT 
--     os.id AS n_ordem,
--     os.description AS servico,
--     os.total_value AS valor,
--     v.brand,
--     v.model,
--     v.plate,
--     v.year,
--     c.name AS cliente,
--     os.status
-- FROM service_orders os
-- INNER JOIN vehicles v ON os.vehicle_id = v.id
-- INNER JOIN customers c ON v.customer_id = c.id
-- ORDER BY os.created DESC;
