-- ============================================
-- TESTES DE INTEGRIDADE REFERENCIAL
-- ============================================
-- Use este script para validar o funcionamento
-- das Foreign Keys e cascatas de deleção

-- ============================================
-- 1. VERIFICAR ESTRUTURA DAS TABELAS
-- ============================================

-- Ver estrutura de vehicles
DESC vehicles;
-- Deve mostrar:
-- - customer_id INT com FK para customers(id)
-- - photo VARCHAR(255) nullable

-- Ver estrutura de service_orders
DESC service_orders;
-- Deve mostrar:
-- - vehicle_id INT com FK para vehicles(id)
-- - status ENUM com valores: aberta, em_andamento, concluida, cancelada

-- ============================================
-- 2. VERIFICAR CONSTRAINTS
-- ============================================

-- Ver todas as FKs da tabela vehicles
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_NAME = 'vehicles' AND COLUMN_NAME = 'customer_id';

-- Ver todas as FKs da tabela service_orders
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_NAME = 'service_orders' AND COLUMN_NAME = 'vehicle_id';

-- ============================================
-- 3. TESTES DE INTEGRIDADE
-- ============================================

-- Teste 1: Tentar inserir veículo com customer_id inexistente
-- Deve retornar erro: Foreign key constraint fails
INSERT INTO vehicles (customer_id, brand, model, year, plate, color)
VALUES (99999, 'Honda', 'Civic', 2020, 'TEST-9999', 'Preto');
-- Resultado esperado: ❌ ERRO (correto!)

-- Teste 2: Tentar inserir OS com vehicle_id inexistente
-- Deve retornar erro: Foreign key constraint fails
INSERT INTO service_orders (vehicle_id, description, total_value)
VALUES (99999, 'Teste', 100.00);
-- Resultado esperado: ❌ ERRO (correto!)

-- Teste 3: Deletar um cliente com veículos associados
-- Deve retornar erro: Cannot delete row (RESTRICT)
DELETE FROM customers WHERE id = 1;
-- Resultado esperado: ❌ ERRO (correto!)

-- Teste 4: Deletar um veículo deve deletar suas ordens (CASCADE)
DELETE FROM vehicles WHERE id = 1;
-- Resultado esperado: ✅ OK, deleta veículo E suas ordens

-- ============================================
-- 4. VERIFICAR ÍNDICES
-- ============================================

-- Ver índices em vehicles
SHOW INDEX FROM vehicles;
-- Deve incluir:
-- - PRIMARY KEY em id
-- - INDEX em customer_id (idx_vehicle_customer)

-- Ver índices em service_orders
SHOW INDEX FROM service_orders;
-- Deve incluir:
-- - PRIMARY KEY em id
-- - INDEX em vehicle_id (idx_service_vehicle)
-- - INDEX em status (idx_service_status)

-- ============================================
-- 5. TESTES DE PERFORMANCE (Double JOIN)
-- ============================================

-- Query com 2 JOINs - deve retornar dados completos
-- Teste para validar se Double JOIN funciona
SELECT 
    os.id,
    os.description,
    os.total_value,
    os.status,
    v.brand,
    v.model,
    v.plate,
    v.year,
    c.name,
    c.cpf,
    c.phone
FROM service_orders os
INNER JOIN vehicles v ON os.vehicle_id = v.id
INNER JOIN customers c ON v.customer_id = c.id
LIMIT 10;

-- ============================================
-- 6. TESTES DE DADOS
-- ============================================

-- Contar veículos por cliente
SELECT 
    c.id,
    c.name,
    COUNT(v.id) as total_veiculos
FROM customers c
LEFT JOIN vehicles v ON c.id = v.customer_id
GROUP BY c.id, c.name
ORDER BY total_veiculos DESC;

-- Contar ordens por veículo
SELECT 
    v.id,
    v.brand,
    v.model,
    v.plate,
    COUNT(os.id) as total_ordens
FROM vehicles v
LEFT JOIN service_orders os ON v.id = os.vehicle_id
GROUP BY v.id, v.brand, v.model, v.plate
ORDER BY total_ordens DESC;

-- Receita total por status
SELECT 
    status,
    COUNT(*) as total_ordens,
    SUM(total_value) as receita_total,
    AVG(total_value) as ticket_medio
FROM service_orders
GROUP BY status;

-- ============================================
-- 7. VALIDAR FOTOS
-- ============================================

-- Listar veículos com foto
SELECT id, brand, model, plate, photo
FROM vehicles
WHERE photo IS NOT NULL AND photo != '';

-- Listar veículos sem foto
SELECT id, brand, model, plate, photo
FROM vehicles
WHERE photo IS NULL OR photo = '';

-- ============================================
-- 8. CLEANUP (Usar apenas se necessário)
-- ============================================

-- Limpar dados de teste (CUIDADO!)
-- DELETE FROM service_orders WHERE id > 100;
-- DELETE FROM vehicles WHERE id > 50;
-- DELETE FROM customers WHERE id > 10;

-- ============================================
-- 9. RELATÓRIOS FINAIS
-- ============================================

-- Relatório consolidado
SELECT 
    'VEÍCULOS' as tipo,
    COUNT(*) as total,
    GROUP_CONCAT(brand) as detalhes
FROM vehicles
UNION ALL
SELECT 
    'ORDENS SERVIÇO' as tipo,
    COUNT(*) as total,
    CONCAT('Valor Total: R$ ', FORMAT(SUM(total_value), 2, 'pt_BR')) as detalhes
FROM service_orders;

-- ============================================
-- RESULTADO ESPERADO
-- ============================================
/*
✅ Teste 1: ❌ ERRO (FK constraint)
✅ Teste 2: ❌ ERRO (FK constraint)  
✅ Teste 3: ❌ ERRO (RESTRICT)
✅ Teste 4: ✅ OK (CASCADE delete)
✅ Índices: Criados corretamente
✅ Double JOIN: Retorna dados completos
✅ Integridade: Garantida
*/
