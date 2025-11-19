--Indices da tabela customers
ALTER TABLE`customers`
  ADD primary key (`id`);

--Indices da tabela users
ALTER TABLE `users`
 ADD primary key (`id`),
 ADD unique key `username` (`username`),
 ADD unique key `email` (`email`);

 --Auto increment
 ALTER TABLE `customers`
  modify `id` int(11) not null Auto_increment, Auto_increment=2;

ALTER TABLE `users`
 modify `id` int(11) not null Auto_increment, Auto_increment=4;