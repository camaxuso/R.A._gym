USE gym;

-- 1. Asegurar registros en ambas sucursales usando valores válidos de role_gym
INSERT INTO usergym (name, LastnameP, LastnameM, phonenum, email, role_gym, location)
VALUES 
  ('Carlos', 'Mendoza', 'Silva', '6641112233', 'carlos.otay@gym.com', 'client', 'OTAY'),
  ('Valeria', 'Ríos', 'Gómez', '6642223344', 'valeria.playas@gym.com', 'client', 'PLAYAS'),
  ('Diego', 'Torres', 'Luna', '6645556677', 'diego.playas@gym.com', 'client', 'PLAYAS');

-- 2. Crear Fragmento Horizontal 1: Sucursal OTAY
DROP TABLE IF EXISTS frag_h_usergym_otay;
CREATE TABLE frag_h_usergym_otay AS
SELECT * FROM usergym WHERE location = 'OTAY';
ALTER TABLE frag_h_usergym_otay ADD PRIMARY KEY (id_user);

-- 3. Crear Fragmento Horizontal 2: Sucursal PLAYAS
DROP TABLE IF EXISTS frag_h_usergym_playas;
CREATE TABLE frag_h_usergym_playas AS
SELECT * FROM usergym WHERE location = 'PLAYAS';
ALTER TABLE frag_h_usergym_playas ADD PRIMARY KEY (id_user);

SELECT * FROM frag_h_usergym_otay;

SELECT * FROM frag_h_usergym_playas;

-- 

CREATE OR REPLACE VIEW v_reconstruccion_horizontal_usergym AS
SELECT * FROM frag_h_usergym_otay
UNION ALL
SELECT * FROM frag_h_usergym_playas;

-- Verificar que la reconstrucción coincide exactamente con la tabla original
SELECT 
  (SELECT COUNT(*) FROM usergym) AS total_original,
  (SELECT COUNT(*) FROM v_reconstruccion_horizontal_usergym) AS total_reconstruido;

SELECT * FROM v_reconstruccion_horizontal_usergym ORDER BY id_user;

-- 

-- 1. Fragmento Vertical 1: Datos operativos públicos (acceso frecuente en recepción)
DROP TABLE IF EXISTS frag_v_usergym_operativo;
CREATE TABLE frag_v_usergym_operativo AS
SELECT id_user, name, LastnameP, LastnameM, role_gym, location
FROM usergym;
ALTER TABLE frag_v_usergym_operativo ADD PRIMARY KEY (id_user);

-- 2. Fragmento Vertical 2: Datos sensibles de contacto (acceso restringido)
DROP TABLE IF EXISTS frag_v_usergym_privado;
CREATE TABLE frag_v_usergym_privado AS
SELECT id_user, phonenum, email
FROM usergym;
ALTER TABLE frag_v_usergym_privado ADD PRIMARY KEY (id_user);

SELECT * FROM frag_v_usergym_operativo;

SELECT * FROM frag_v_usergym_privado;

-- 

CREATE OR REPLACE VIEW v_reconstruccion_vertical_usergym AS
SELECT 
  o.id_user,
  o.name,
  o.LastnameP,
  o.LastnameM,
  p.phonenum,
  p.email,
  o.role_gym,
  o.location
FROM frag_v_usergym_operativo o
INNER JOIN frag_v_usergym_privado p ON o.id_user = p.id_user;

SELECT * FROM v_reconstruccion_vertical_usergym ORDER BY id_user;