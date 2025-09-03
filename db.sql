CREATE DATABASE IF NOT EXISTS proveedores_db;
USE proveedores_db;
CREATE TABLE proveedores (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), correo VARCHAR(100), empresa VARCHAR(100));