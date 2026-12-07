<?php
// pedidos/listar_pedidos.php - consulta simple con INNER JOIN para el panel de administración
require_once __DIR__ . '/../conexion.php';
$pdo = conectarBD();

$pedidos = $pdo->query("
    SELECT p.id_pedido, c.nombre AS cliente, p.estado, p.total, p.fecha_creacion,
           COUNT(d.id_detalle) AS lineas
    FROM PEDIDO p
    INNER JOIN CLIENTE c ON c.id_cliente = p.id_cliente
    LEFT  JOIN PEDIDO_DETALLE d ON d.id_pedido = p.id_pedido
    GROUP BY p.id_pedido, c.nombre, p.estado, p.total, p.fecha_creacion
    ORDER BY p.fecha_creacion DESC
")->fetchAll();
?>
<table>
    <thead>
        <tr><th>ID</th><th>Cliente</th><th>Estado</th><th>Líneas</th>
            <th class="num">Total</th><th>Fecha</th></tr>
    </thead>
    <tbody>
    <?php foreach ($pedidos as $p): ?>
        <tr>
            <td><?= $p['id_pedido'] ?></td>
            <td><?= htmlspecialchars($p['cliente']) ?></td>
            <td><span class="badge badge-<?= $p['estado'] ?>"><?= $p['estado'] ?></span></td>
            <td class="num"><?= $p['lineas'] ?></td>
            <td class="num">$<?= number_format((float) $p['total'], 2) ?></td>
            <td><?= $p['fecha_creacion'] ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
