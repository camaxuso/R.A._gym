-- Separación de funciones y menor privilegio en MariaDB 13.0
CREATE USER IF NOT EXISTS 'gym_app'@'localhost' IDENTIFIED BY 'AppGym2026!';
CREATE USER IF NOT EXISTS 'gym_backup'@'localhost' IDENTIFIED BY 'BakGym2026!';
CREATE USER IF NOT EXISTS 'repl'@'localhost' IDENTIFIED BY 'ReplGym2026!';

-- Privilegios granulares: gym_app opera tablas de negocio, pero solo inserta/lee bitácora
GRANT SELECT, INSERT ON gym.bitacora_auditoria TO 'gym_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON gym.usergym TO 'gym_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON gym.Payment TO 'gym_app'@'localhost';
-- (Resto de tablas operativas...)

-- Privilegios de respaldo y replicación
GRANT SELECT, LOCK TABLES, SHOW VIEW, EVENT, TRIGGER, RELOAD, PROCESS ON *.* TO 'gym_backup'@'localhost';
GRANT REPLICATION SLAVE ON *.* TO 'repl'@'localhost';
FLUSH PRIVILEGES;