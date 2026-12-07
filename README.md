# tienda-lux

Aplicación web de comercio electrónico de la tienda LUX, desarrollada en PHP 8 con
MySQL 8.0 (InnoDB) y PDO. Módulo en desarrollo: **gestión de pedidos**.

## Requisitos

- PHP 8.2 o superior con extensión `pdo_mysql`
- MySQL 8.0
- Servidor web Apache o el servidor embebido de PHP

## Instalación

```bash
git clone https://github.com/FandeKinokoteikoku/tienda-lux.git
cd tienda-lux
cp .env.example .env          # credenciales locales, nunca se versiona
mysql -u root -p < database/2026_12_07_pedidos.sql
php -S localhost:8000
```

## Estructura

```
conexion.php                  conexión PDO con manejo de excepciones
database/                     migraciones y datos iniciales
pedidos/crear_pedido.php      alta transaccional de pedidos
pedidos/listar_pedidos.php    listado del panel de administración
assets/js/pedidos.js          validación en el cliente
```

## Flujo de trabajo

- `main` protegida: todo cambio entra por pull request con revisión.
- Una rama por funcionalidad: `feature/<nombre>`.
- Commits con prefijo `add:`, `feat:`, `fix:` o `docs:` y mensaje en modo imperativo.
- Las credenciales de la pasarela viajan por variables de entorno (`.env`), nunca en el código.
