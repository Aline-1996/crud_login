-- Tabela de Veículos
CREATE TABLE IF NOT EXISTS `vehicles` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `customer_id` int(11) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `model` varchar(150) NOT NULL,
  `year` int(4) NOT NULL,
  `plate` varchar(10) UNIQUE NOT NULL,
  `color` varchar(50),
  `photo` varchar(255),
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  CONSTRAINT `fk_vehicles_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela de Ordens de Serviço
CREATE TABLE IF NOT EXISTS `service_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `vehicle_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `total_value` decimal(10, 2) DEFAULT 0.00,
  `status` enum('aberta','em_andamento','concluida','cancelada') DEFAULT 'aberta',
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  CONSTRAINT `fk_service_orders_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Índices para melhor performance
CREATE INDEX `idx_vehicle_customer` ON `vehicles` (`customer_id`);
CREATE INDEX `idx_service_vehicle` ON `service_orders` (`vehicle_id`);
CREATE INDEX `idx_service_status` ON `service_orders` (`status`);
