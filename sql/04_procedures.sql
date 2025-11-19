-- ==========================================================
-- PROCEDURES ÚTEIS PARA O PROJETO CRUD
-- ==========================================================

DELIMITER $$

-- 1. Resetar senha de um usuário
CREATE PROCEDURE proc_reset_password(IN p_user_id INT, IN p_new_password VARCHAR(255))
BEGIN
    UPDATE users
    SET password = p_new_password,
        modified = NOW()
    WHERE id = p_user_id;
END $$

-- 2. Listar todos os clientes de uma cidade
CREATE PROCEDURE proc_list_customers_by_city(IN p_city VARCHAR(100))
BEGIN
    SELECT id, name, cpf, city, state, created, modified
    FROM customers
    WHERE city = p_city
    ORDER BY name ASC;
END $$

-- 3. Contar clientes por estado
CREATE PROCEDURE proc_count_customers_by_state()
BEGIN
    SELECT state, COUNT(*) AS total_clientes
    FROM customers
    GROUP BY state
    ORDER BY total_clientes DESC;
END $$

-- 4. Inserir novo cliente rapidamente
CREATE PROCEDURE proc_add_customer(
    IN p_name VARCHAR(150),
    IN p_cpf VARCHAR(14),
    IN p_birthdate DATE,
    IN p_sex VARCHAR(1),
    IN p_address VARCHAR(150),
    IN p_hood VARCHAR(100),
    IN p_number VARCHAR(3),
    IN p_complement VARCHAR(150),
    IN p_zip_code VARCHAR(10),
    IN p_city VARCHAR(100),
    IN p_state VARCHAR(100),
    IN p_phone VARCHAR(13),
    IN p_mobile VARCHAR(13)
)
BEGIN
    INSERT INTO customers (name, cpf, birthdate, sex, address, hood, number, complement, zip_code, city, state, phone, mobile, created, modified)
    VALUES (p_name, p_cpf, p_birthdate, p_sex, p_address, p_hood, p_number, p_complement, p_zip_code, p_city, p_state, p_phone, p_mobile, NOW(), NOW());
END $$

-- 5. Buscar usuário por username
CREATE PROCEDURE proc_find_user_by_username(IN p_username VARCHAR(50))
BEGIN
    SELECT id, name, username, email, access_level, created, modified
    FROM users
    WHERE username = p_username;
END $$

DELIMITER ;
