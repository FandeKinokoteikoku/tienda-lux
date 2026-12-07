# Módulo de pedidos

## Modelo de datos

| Tabla | Propósito |
| --- | --- |
| `PEDIDO` | Cabecera del pedido: cliente, estado, total y fecha. |
| `PEDIDO_DETALLE` | Líneas del pedido: producto, cantidad y precio unitario al momento de la compra. |

Se separó el detalle del pedido porque un pedido puede incluir varios productos y la
tabla `COMPRA` del proyecto original solo admitía uno, lo que impedía calcular el
total y descontar stock de forma consistente.

## Endpoints

| Archivo | Método | Descripción |
| --- | --- | --- |
| `pedidos/crear_pedido.php` | `POST` | Registra el pedido y sus líneas en una transacción. Devuelve JSON. |
| `pedidos/listar_pedidos.php` | `GET` | Tabla HTML con los pedidos del panel de administración. |

`crear_pedido.php` exige token CSRF de sesión, valida el cliente y cada ítem, bloquea
la fila del producto con `FOR UPDATE` y calcula el total en el servidor. El precio que
envía el navegador se ignora.

## Cómo probar

```bash
mysql -u root -p TIENDA < database/2026_12_07_pedidos.sql
php -S localhost:8000
```

1. Enviar un `POST` con `id_cliente`, `csrf` y `items` (dos productos con stock).
2. Verificar en `listar_pedidos.php` que el total coincide con precio × cantidad.
3. Repetir con una cantidad mayor al stock: la transacción se revierte y responde 409.

## Pendiente

La confirmación del pago queda en el issue de la pasarela: el pedido pasa a `pagado`
solo cuando la pasarela confirma la transacción por webhook.
