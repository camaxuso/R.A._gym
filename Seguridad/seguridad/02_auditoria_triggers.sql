USE gym;

CREATE TABLE IF NOT EXISTS bitacora_auditoria (
  id_auditoria BIGINT AUTO_INCREMENT PRIMARY KEY,
  tabla_afectada VARCHAR(60) NOT NULL,
  id_registro INT NOT NULL,
  accion ENUM('INSERT', 'UPDATE', 'DELETE') NOT NULL,
  valor_anterior TEXT NULL,
  valor_nuevo TEXT NULL,
  usuario_bd VARCHAR(128) NOT NULL,
  instante TIMESTAMP(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

DROP TRIGGER IF EXISTS trg_audit_payment_update;
CREATE TRIGGER trg_audit_payment_update
AFTER UPDATE ON Payment
FOR EACH ROW
INSERT INTO bitacora_auditoria (tabla_afectada, id_registro, accion, valor_anterior, valor_nuevo, usuario_bd)
VALUES ('Payment', OLD.id_payment, 'UPDATE', CONCAT('Monto: ', OLD.sum, ' | Método: ', OLD.payment_method), CONCAT('Monto: ', NEW.sum, ' | Método: ', NEW.payment_method), USER());