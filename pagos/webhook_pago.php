<?php
// pagos/webhook_pago.php - confirma el pago del pedido cuando la pasarela lo notifica
declare(strict_types=1);
require_once __DIR__ . '/../conexion.php';

$cuerpo = file_get_contents('php://input');
$firma  = $_SERVER['HTTP_X_FIRMA'] ?? '';
$secreto = getenv('PAGO_CLAVE_SECRETA') ?: '';

if ($secreto === '' || !hash_equals(hash_hmac('sha256', $cuerpo, $secreto), $firma)) {
    http_response_code(401);
    exit('Firma inválida');
}

$evento = json_decode($cuerpo, true);
if (!is_array($evento) || empty($evento['id']) || empty($evento['pedido'])) {
    http_response_code(400);
    exit('Evento inválido');
}

$pdo = conectarBD();

try {
    $pdo->beginTransaction();

    // La clave única de id_externo evita aplicar dos veces el mismo evento.
    $pdo->prepare(
        "INSERT INTO PAGO_EVENTO (id_pedido, id_externo, estado_pasarela, monto, firma_valida)
         VALUES (:ped, :ext, :estado, :monto, 1)"
    )->execute([
        ':ped'    => (int) $evento['pedido'],
        ':ext'    => (string) $evento['id'],
        ':estado' => (string) ($evento['estado'] ?? 'desconocido'),
        ':monto'  => (float) ($evento['monto'] ?? 0),
    ]);

    // Solo se marca pagado si la pasarela confirma y el pedido sigue pendiente.
    if (($evento['estado'] ?? '') === 'aprobado') {
        $pdo->prepare(
            "UPDATE PEDIDO SET estado = 'pagado'
             WHERE id_pedido = :ped AND estado = 'pendiente'"
        )->execute([':ped' => (int) $evento['pedido']]);
    }

    $pdo->commit();
    http_response_code(200);
    echo json_encode(['ok' => true]);
} catch (PDOException $e) {
    $pdo->rollBack();
    // 23000 = clave duplicada: el evento ya se habia procesado.
    if ($e->getCode() === '23000') {
        http_response_code(200);
        exit(json_encode(['ok' => true, 'repetido' => true]));
    }
    error_log('Error en webhook de pago: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false]);
}
