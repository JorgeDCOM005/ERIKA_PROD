-- =====================================================================
--  BDMovilII  -  Sistema de Pedidos (versión simplificada PHP + MySQL)
--  Importar este archivo desde phpMyAdmin (pestaña "Importar")
--  o desde la consola:  mysql -u root < bdmovil.sql
-- =====================================================================

DROP DATABASE IF EXISTS BDMovilII;
CREATE DATABASE BDMovilII CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE BDMovilII;

-- ---------------------------------------------------------------------
--  Tablas
-- ---------------------------------------------------------------------
CREATE TABLE Categorias (
    IdCategoria  INT AUTO_INCREMENT PRIMARY KEY,
    Nombre       VARCHAR(100) NOT NULL
);

CREATE TABLE Clientes (
    IdCliente   INT AUTO_INCREMENT PRIMARY KEY,
    Nombre      VARCHAR(50)  NOT NULL,
    Apellido    VARCHAR(50)  NOT NULL,
    Correo      VARCHAR(50)  NULL,
    Telefono    VARCHAR(15)  NULL,
    Direccion   VARCHAR(300) NULL
);

CREATE TABLE Productos (
    IdProducto    INT AUTO_INCREMENT PRIMARY KEY,
    Nombre        VARCHAR(150)   NOT NULL,
    Precio        DECIMAL(18,2)  NOT NULL DEFAULT 0,
    Stock         INT            NOT NULL DEFAULT 0,
    IdCategoria   INT            NOT NULL,
    FechaRegistro DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prod_categoria
        FOREIGN KEY (IdCategoria) REFERENCES Categorias(IdCategoria)
);

CREATE TABLE Pedidos (
    IdPedido     INT AUTO_INCREMENT PRIMARY KEY,
    IdCliente    INT       NOT NULL,
    IdProducto   INT       NOT NULL,
    Cantidad     INT       NOT NULL DEFAULT 1,
    FechaPedido  DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ped_cliente
        FOREIGN KEY (IdCliente)  REFERENCES Clientes(IdCliente),
    CONSTRAINT fk_ped_producto
        FOREIGN KEY (IdProducto) REFERENCES Productos(IdProducto)
);

-- ---------------------------------------------------------------------
--  Datos de ejemplo
-- ---------------------------------------------------------------------
INSERT INTO Categorias (Nombre) VALUES
    ('Bebidas'), ('Snacks'), ('Limpieza'), ('Electrónica');

INSERT INTO Clientes (Nombre, Apellido, Correo, Telefono, Direccion) VALUES
    ('María',  'López',   'maria@correo.com',  '99887766', 'Col. Centro, Choluteca'),
    ('Carlos', 'Funes',   'carlos@correo.com', '99112233', 'Barrio El Centro, Tegucigalpa'),
    ('Ana',    'Reyes',   'ana@correo.com',    '98765432', 'Col. Kennedy, Tegucigalpa');

INSERT INTO Productos (Nombre, Precio, Stock, IdCategoria) VALUES
    ('Refresco 600ml',   18.00, 120, 1),
    ('Galletas',          12.50,  80, 2),
    ('Jabón líquido 1L',  45.00,  40, 3),
    ('Audífonos',        350.00,  15, 4);

INSERT INTO Pedidos (IdCliente, IdProducto, Cantidad) VALUES
    (1, 1, 3),
    (2, 4, 1),
    (3, 2, 5);
