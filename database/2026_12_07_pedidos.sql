-- 2026_12_07_pedidos.sql
-- Estructura de pedidos: un pedido puede incluir varias líneas de detalle.

CREATE TABLE IF NOT EXISTS PEDIDO (
    id_pedido      INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente     INT NOT NULL,
    estado         ENUM('pendiente','pagado','enviado','entregado','cancelado')
                   NOT NULL DEFAULT 'pendiente',
    total          DECIMAL(10,2) NOT NULL CHECK (total > 0),
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedido_cliente
        FOREIGN KEY (id_cliente) REFERENCES CLIENTE(id_cliente)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS PEDIDO_DETALLE (
    id_detalle      INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido       INT NOT NULL,
    id_producto     INT NOT NULL,
    cantidad        INT NOT NULL CHECK (cantidad > 0),
    precio_unitario DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_pedido
        FOREIGN KEY (id_pedido) REFERENCES PEDIDO(id_pedido) ON DELETE CASCADE,
    CONSTRAINT fk_detalle_producto
        FOREIGN KEY (id_producto) REFERENCES PRODUCTO(id_producto),
    CONSTRAINT uq_detalle UNIQUE (id_pedido, id_producto)
) ENGINE=InnoDB;

CREATE INDEX idx_pedido_estado ON PEDIDO (estado, fecha_creacion);
