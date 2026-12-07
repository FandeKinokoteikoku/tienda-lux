-- 2026_12_07_pago_eventos.sql
-- Registro de las notificaciones de la pasarela de pago (auditoria e idempotencia).

CREATE TABLE IF NOT EXISTS PAGO_EVENTO (
    id_evento       INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido       INT NOT NULL,
    id_externo      VARCHAR(120) NOT NULL,
    estado_pasarela VARCHAR(40) NOT NULL,
    monto           DECIMAL(10,2) NOT NULL,
    firma_valida    TINYINT(1) NOT NULL DEFAULT 0,
    recibido_en     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_evento_pedido
        FOREIGN KEY (id_pedido) REFERENCES PEDIDO(id_pedido),
    CONSTRAINT uq_evento_externo UNIQUE (id_externo)
) ENGINE=InnoDB;

CREATE INDEX idx_evento_pedido ON PAGO_EVENTO (id_pedido, recibido_en);
