-- ==========================================================
-- CONSULTAS DE EXEMPLO PARA APOIO AO DESENVOLVIMENTO
-- ==========================================================

-- 1. Listar todos os usuários
SELECT id, name, username, email, access_level, created, modified
FROM users
ORDER BY created DESC;

-- 2. Listar apenas usuários administradores
SELECT id, name, email, created
FROM users
WHERE access_level = 'admin'
ORDER BY created DESC;

-- 3. Listar clientes por cidade
SELECT id, name, city, state, created
FROM customers
WHERE city = 'Centro'
ORDER BY name ASC;

-- 4. Buscar cliente por CPF (exemplo com placeholder)
SELECT id, name, cpf, email, created
FROM customers
WHERE cpf = '123.456.789-00';

-- 5. Contar total de usuários por nível de acesso
SELECT access_level, COUNT(*) AS total
FROM users
GROUP BY access_level;

-- 6. Contar total de clientes por cidade
SELECT city, COUNT(*) AS total_clientes
FROM customers
GROUP BY city
ORDER BY total_clientes DESC;

-- 7. Últimos clientes cadastrados (limit 5)
SELECT id, name, city, created
FROM customers
ORDER BY created DESC
LIMIT 5;

-- 8. Últimos usuários cadastrados (limit 5)
SELECT id, name, username, access_level, created
FROM users
ORDER BY created DESC
LIMIT 5;
