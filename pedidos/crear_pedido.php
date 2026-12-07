<?php
// pedidos/crear_pedido.php - registra un pedido con varias líneas en una transacción
require_once __DIR__ . '/../conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    http_response_code(403);
    exit('Token CSRF inválido');
}

$pdo = conectarBD();
$idCliente = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);
$items     = json_decode($_POST['items'] ?? '[]', true);

if (!$idCliente || !is_array($items) || count($items) === 0) {
    exit('Pedido inválido: se requiere cliente y al menos un producto.');
}

try {
    $pdo->beginTransaction();

    $stmtPedido = $pdo->prepare(
        "INSERT INTO PEDIDO (id_cliente, estado, total) VALUES (:cli, 'pendiente', 1)"
    );
    $stmtPedido->execute([':cli' => $idCliente]);
    $idPedido = (int) $pdo->lastInsertId();

    $stmtProd    = $pdo->prepare("SELECT precio, stock FROM PRODUCTO WHERE id_producto = :id FOR UPDATE");
    $stmtDetalle = $pdo->prepare(
        "INSERT INTO PEDIDO_DETALLE (id_pedido, id_producto, cantidad, precio_unitario)
         VALUES (:ped, :prod, :cant, :precio)"
    );
    $stmtStock = $pdo->prepare("UPDATE PRODUCTO SET stock = stock - :cant WHERE id_producto = :id");

    $total = 0;
    foreach ($items as $item) {
        $idProducto = filter_var($item['id_producto'] ?? null, FILTER_VALIDATE_INT);
        $cantidad   = filter_var($item['cantidad'] ?? null, FILTER_VALIDATE_INT);
        if (!$idProducto || !$cantidad || $cantidad <= 0) {
            throw new InvalidArgumentException('Producto o cantidad inválidos.');
        }

        $stmtProd->execute([':id' => $idProducto]);
        $prod = $stmtProd->fetch();
        if (!$prod || $prod['stock'] < $cantidad) {
            throw new RuntimeException("Stock insuficiente para el producto $idProducto.");
        }

        // El precio y el total siempre se calculan en el servidor: el cliente no los envía.
        $stmtDetalle->execute([
            ':ped' => $idPedido, ':prod' => $idProducto,
            ':cant' => $cantidad, ':precio' => $prod['precio'],
        ]);
        $stmtStock->execute([':cant' => $cantidad, ':id' => $idProducto]);
        $total += (float) $prod['precio'] * $cantidad;
    }

    $pdo->prepare("UPDATE PEDIDO SET total = :total WHERE id_pedido = :id")
        ->execute([':total' => $total, ':id' => $idPedido]);

    $pdo->commit();
    echo json_encode(['ok' => true, 'id_pedido' => $idPedido, 'total' => $total]);
} catch (Throwable $e) {
    $pdo->rollBack();
    error_log('Error al crear pedido: ' . $e->getMessage());
    http_response_code(409);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
