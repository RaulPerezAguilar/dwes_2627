-- Active: 1789981280242@@127.0.0.1@3306@dwes_tienda
/*
    Crear el usuario user_dwes_tienda con contraseña 123456 y otorgarle permisos de lectura y escritura sobre la base de datos dwes_tienda
*/

CREATE USER IF NOT EXISTS 'user_dwes_tienda'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_tienda.* TO 'user_dwes_tienda'@'localhost';

