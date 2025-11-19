-- ==========================================================
-- TRIGGERS ÚTEIS PARA O PROJETO CRUD
-- ==========================================================

-- 1. Atualiza automaticamente o campo 'modified' em 'customers'
DELIMITER //
CREATE TRIGGER trg_customers_before_update
BEFORE UPDATE ON customers
FOR EACH ROW
BEGIN
    SET NEW.modified = CURRENT_TIMESTAMP;
END;
//
DELIMITER ;

-- 2. Atualiza automaticamente o campo 'modified' em 'users'
DELIMITER //
CREATE TRIGGER trg_users_before_update
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    SET NEW.modified = CURRENT_TIMESTAMP;
END;
//
DELIMITER ;

-- 3. Cria log de operações em usuários (auditoria simples)
-- Tabela auxiliar de log
CREATE TABLE IF NOT EXISTS users_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action ENUM('INSERT','UPDATE','DELETE') NOT NULL,
    log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    old_name VARCHAR(150),
    old_email VARCHAR(100),
    new_name VARCHAR(150),
    new_email VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Trigger de INSERT em users
DELIMITER //
CREATE TRIGGER trg_users_after_insert
AFTER INSERT ON users
FOR EACH ROW
BEGIN
    INSERT INTO users_log (user_id, action, new_name, new_email)
    VALUES (NEW.id, 'INSERT', NEW.name, NEW.email);
END;
//
DELIMITER ;

-- Trigger de UPDATE em users
DELIMITER //
CREATE TRIGGER trg_users_after_update
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    INSERT INTO users_log (user_id, action, old_name, old_email, new_name, new_email)
    VALUES (OLD.id, 'UPDATE', OLD.name, OLD.email, NEW.name, NEW.email);
END;
//
DELIMITER ;

-- Trigger de DELETE em users
DELIMITER //
CREATE TRIGGER trg_users_after_delete
AFTER DELETE ON users
FOR EACH ROW
BEGIN
    INSERT INTO users_log (user_id, action, old_name, old_email)
    VALUES (OLD.id, 'DELETE', OLD.name, OLD.email);
END;
//
DELIMITER ;
