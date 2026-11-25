-- Active: 1789981280242@@127.0.0.1@3306@mysql
CREATE USER 'dwes_tienda'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_tienda.* TO 'dwes_tienda'@'localhost';
flush privileges;