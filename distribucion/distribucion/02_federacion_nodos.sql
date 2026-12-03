-- 1. Asegurar que el nodo 3307 acepte escrituras para recibir sus fragmentos
SET GLOBAL read_only = OFF;

-- 2. Crear la base de datos de la sucursal PLAYAS en el nodo 3307
CREATE DATABASE IF NOT EXISTS gym_nodo_playas;
USE gym_nodo_playas;

-- 3. Crear la tabla física que almacenará exclusivamente los registros de PLAYAS
DROP TABLE IF EXISTS usergym_playas_remoto;
CREATE TABLE usergym_playas_remoto (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  LastnameP VARCHAR(50) NOT NULL,
  LastnameM VARCHAR(50) NULL,
  phonenum VARCHAR(20) NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  role_gym VARCHAR(30) NOT NULL,
  location VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

-- 4. Insertar los registros correspondientes a la sucursal PLAYAS en el puerto 3307
INSERT INTO usergym_playas_remoto (id_user, name, LastnameP, LastnameM, phonenum, email, role_gym, location)
VALUES 
  (2, 'Valeria', 'Ríos', 'Gómez', '6642223344', 'valeria.playas@gym.com', 'client', 'PLAYAS'),
  (3, 'Diego', 'Torres', 'Luna', '6645556677', 'diego.playas@gym.com', 'client', 'PLAYAS');

-- 5. Crear usuario de enlace federado para que el nodo 3306 pueda consultar y escribir aquí
CREATE USER IF NOT EXISTS 'federado_gym'@'127.0.0.1' IDENTIFIED BY 'FedGym2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON gym_nodo_playas.* TO 'federado_gym'@'127.0.0.1';
FLUSH PRIVILEGES;

SELECT * FROM usergym_playas_remoto;

SELECT * FROM gym_nodo_playas.usergym_playas_remoto;

-- 

-- 1. Verificar que el motor FEDERATED esté activo en MariaDB 13.0
SHOW ENGINES;

INSTALL SONAME 'ha_federatedx';

-- 

-- 2. Definir la conexión lógica hacia el servidor del puerto 3307
DROP SERVER IF EXISTS srv_nodo_playas;
CREATE SERVER srv_nodo_playas
FOREIGN DATA WRAPPER mysql
OPTIONS (
  USER 'federado_gym',
  PASSWORD 'FedGym2026!',
  HOST '127.0.0.1',
  PORT 3307,
  DATABASE 'gym_nodo_playas'
);

-- 3. Crear la tabla FEDERATED local que apunta en tiempo real al puerto 3307
DROP TABLE IF EXISTS fed_usergym_playas;
CREATE TABLE fed_usergym_playas (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  LastnameP VARCHAR(50) NOT NULL,
  LastnameM VARCHAR(50) NULL,
  phonenum VARCHAR(20) NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  role_gym VARCHAR(30) NOT NULL,
  location VARCHAR(30) NOT NULL
) ENGINE=FEDERATED
CONNECTION='srv_nodo_playas/usergym_playas_remoto';

-- 4. Consultar desde el puerto 3306 los datos que viven físicamente en el puerto 3307
SELECT * FROM fed_usergym_playas;

-- 

-- 1. Crear Vista Global Distribuida combinando ambos puertos (3306 + 3307)
CREATE OR REPLACE VIEW v_global_usergym_distribuido AS
SELECT id_user, name, LastnameP, LastnameM, phonenum, email, role_gym, location
FROM frag_h_usergym_otay
UNION ALL
SELECT id_user, name, LastnameP, LastnameM, phonenum, email, role_gym, location
FROM fed_usergym_playas;

-- 2. Probar escritura distribuida: insertar en fed_usergym_playas desde el puerto 3306
INSERT INTO fed_usergym_playas (id_user, name, LastnameP, LastnameM, phonenum, email, role_gym, location)
VALUES (4, 'Fernanda', 'Cruz', 'Mora', '6649998877', 'fernanda.playas@gym.com', 'client', 'PLAYAS');

-- 3. Consultar la vista global completa desde el puerto 3306
SELECT * FROM v_global_usergym_distribuido ORDER BY id_user;