-- ==========================================================
-- VIEWS ÚTEIS PARA O PROJETO CRUD
-- ==========================================================

-- 1. View de resumo de clientes
-- Mostra os clientes com nome, CPF, cidade e estado
CREATE OR REPLACE VIEW view_customers_summary AS
SELECT 
    id,
    name AS cliente,
    cpf,
    city,
    state,
    created,
    modified
FROM customers;

-- 2. View de resumo de usuários
-- Lista os dados principais sem expor a senha
CREATE OR REPLACE VIEW view_users_summary AS
SELECT 
    id,
    name AS usuario,
    username,
    email,
    access_level,
    created,
    modified
FROM users;

-- 3. View de clientes por estado (agrupado)
CREATE OR REPLACE VIEW view_customers_by_state AS
SELECT 
    state,
    COUNT(*) AS total_clientes
FROM customers
GROUP BY state
ORDER BY total_clientes DESC;

-- 4. View de clientes por cidade (agrupado)
CREATE OR REPLACE VIEW view_customers_by_city AS
SELECT 
    city,
    COUNT(*) AS total_clientes
FROM customers
GROUP BY city
ORDER BY total_clientes DESC;

-- 5. View de últimos usuários cadastrados (últimos 10)
CREATE OR REPLACE VIEW view_latest_users AS
SELECT 
    id,
    name,
    username,
    email,
    access_level,
    created
FROM users
ORDER BY created DESC
LIMIT 10;
