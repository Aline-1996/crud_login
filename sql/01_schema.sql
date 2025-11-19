--Tabela de clientes
create table if not exists `customers`(
    `id` int(11) not null,
    `name` varchar(150) not null,
    `cpf` varchar(14) not null,
    `birthdate` date not null,
    `sex` varchar(1) not null,
    `address` varchar(150) not null,
    `hood` varchar(100) not null,
    `number` varchar(3) not null,
    `complement` varchar(150) not null,
    `zip_cpde` varchar(10) not null,
    `city` varchar(100) not null,
    `state` varchar(100) not null,
    `phone` varchar(13) not null,
    `mobile` varchar(13) not null,
    `created` timestamp not null default current_timestamp(),
    `modified` timestamp not null default current_timestamp() on update current_timestamp()
) ENGINE=InnoDB default charset=utf8mb4 collate=utf8mb4_general_ci;

--Tabela de usuários
create table if not exists `users`(
    `id` int(11) not null,
    `name` varchar(150) default null,
    `username` varchar(50) default null,
    `email` varchar(100) default null,
    `password` varchar(255) default null,
    `access_level` enum ('admin', 'funcionario', 'cliente') default 'cliente',
    `created` timestamp not null default current_timestamp(),
    `modified` timestamp not null default current_timestamp() on update current_timestamp()
)  ENGINE=InnoDB default charset=utf8mb4 collate=utf8mb4_general_ci;
