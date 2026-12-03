DROP USER IF EXISTS 'user_dwes_tienda'@'localhost';
CREATE USER 'user_dwes_tienda'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_tienda.* TO 'user_dwes_tienda'@'localhost';
FLUSH PRIVILEGES;