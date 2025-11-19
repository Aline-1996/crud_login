-- ==========================================================
-- DADOS INICIAIS PARA O SISTEMA
-- ==========================================================
 
-- Inserindo clientes de exemplo
INSERT INTO `customers`
(`name`, `cpf`, `birthdate`, `sex`, `address`, `hood`, `number`, `complement`, `zip_code`, `city`, `state`, `phone`, `mobile`, `created`, `modified`)
VALUES
('Fulano de Tal', '123.456.789-00', '1989-01-01', 'M', 'Rua da Web', 'Internet', '1', 'Casa', '12.345-689', 'Centro', 'PR', '41 5555-5555', '41 55555-5555', '2025-08-14 11:46:42', '2025-08-14 11:46:42');
 
-- Inserindo usuários de exemplo
INSERT INTO `users`
(`name`, `username`, `email`, `password`, `access_level`, `created`, `modified`)
VALUES
('Administrador', 'adminuser', 'admin@gmail.com', '$2y$10$SRAU4GIaEMnRs2O/12D7K.LqLZ6DugIih2eKWpE/qjbEbgHnyIpwK', 'admin',        '2025-08-14 11:58:46', '2025-08-14 11:58:46'),
('Funcionário',  'funcuser', 'funcionario@gmail.com', '$2y$10$SRAU4GIaEMnRs2O/12D7K.LqLZ6DugIih2eKWpE/qjbEbgHnyIpwK', 'funcionario', '2025-08-14 11:59:20', '2025-08-14 11:59:20'),
('Cliente',      'clientuser', 'cliente@gmail.com', '$2y$10$SRAU4GIaEMnRs2O/12D7K.LqLZ6DugIih2eKWpE/qjbEbgHnyIpwK', 'cliente',     '2025-08-14 11:59:20', '2025-08-14 11:59:20');
-- Senha para todos os usuários acima: 123456
-- Senha gerada com o comando PHP: echo password_hash('123456', PASSWORD_DEFAULT);
 