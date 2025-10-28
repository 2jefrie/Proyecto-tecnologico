create database day_fresh;
use day_fresh;

create table usuarios (
    id_usuario int auto_increment primary key,
    nombre varchar(255) not null,
    correo varchar(255) not null unique,
    contrasena varchar(255) not null,
    fecha_registro timestamp default current_timestamp
);

create table productos (
    id_producto int auto_increment primary key,
    producto varchar(255) not null,
    aroma varchar(255),
    existencia int default 0,
    precio decimal(10,2) not null,
    imagen varchar(255),
    fecha_registro timestamp default current_timestamp
);

create table pedidos (
    id_pedido int auto_increment primary key,
    productos json not null,
    total decimal(10,2) not null,
    direccion varchar(255) not null,
    fecha_pedido datetime default current_timestamp
);


insert into usuarios (nombre, correo, contrasena) 
values ('Jefrye', 'jefryechoxom9@gmail.com', 'jh123456');

select * from usuarios ;
select * from pedidos ;
select * from productos