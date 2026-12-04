-- Enlace del nodo espejo (puerto 3307) al primario (puerto 3306)
CHANGE MASTER TO
  MASTER_HOST='127.0.0.1',
  MASTER_PORT=3306,
  MASTER_USER='repl',
  MASTER_PASSWORD='ReplGym2026!',
  MASTER_USE_GTID=slave_pos;
START SLAVE;

-- Protocolo de promoción ante caída del primario (Failover)
-- STOP SLAVE;
-- RESET SLAVE ALL;
-- SET GLOBAL read_only = OFF;