-- TESTES DE PROCEDURES

-- Resetar senha de um usuário (exemplo com id=1)
CALL proc_reset_password(1, '$2y$10$hash_aqui');

-- Listar clientes da cidade "Centro"
CALL proc_list_customers_by_city('Centro');

-- Contar clientes por estado
CALL proc_count_customers_by_state();

-- Inserir cliente rapidamente
CALL proc_add_customer(
  'Novo Cliente', '987.654.321-00', '1990-05-15', 'F',
  'Av. Exemplo', 'Bairro Teste', '123', 'Apto 1',
  '80.000-000', 'Curitiba', 'PR', '41 3333-4444', '41 99999-8888'
);

-- Buscar usuário pelo username
CALL proc_find_user_by_username('adminuser');

-- ==========================================================
-- TESTES DE VIEWS

-- Ver resumo de clientes
SELECT * FROM view_customers_summary;

-- Ver resumo de usuários
SELECT * FROM view_users_summary;

-- Consultar clientes por estado
SELECT * FROM view_customers_by_state;

-- Consultar clientes por cidade
SELECT * FROM view_customers_by_city;

-- Ver os últimos usuários cadastrados
SELECT * FROM view_latest_users;

-- ==========================================================
-- TESTES DE TRIGGERS

-- Inserir um novo usuário
INSERT INTO users (name, username, email, password, access_level) 
VALUES ('Teste Trigger', 'teste', 'teste@teste.com', '123', 'cliente');

-- Editar usuário
UPDATE users SET name = 'Trigger Atualizado' WHERE id = 1;

-- Deletar usuário
DELETE FROM users WHERE id = 2;

-- Consultar log
SELECT * FROM users_log;
