# POS Extra — Punto de Venta (Laravel 9)

Sistema web de **punto de venta** con una sola cuenta de acceso para todos
(staff y clientes), gestión de productos con imágenes, saldo/tarjeta de
crédito para clientes (con su propio registro y verificación por correo),
administración de usuarios con roles, reportes de ventas exportables, y modo
oscuro/claro. Construido con **Laravel 9 + MariaDB**. Diseño propio
(negro / azul / blanco), sin emojis, con iconos SVG hechos a mano.

---

## Una sola cuenta para todos

Todo el mundo se registra y entra desde **las mismas dos páginas**:
- **`/registro`** — único formulario de registro (cualquiera que se registre aquí
  obtiene una cuenta de **cliente**, con saldo y tarjeta de crédito).
- **`/ingresar`** — único formulario de inicio de sesión. El sistema revisa el
  **rol** de la cuenta y manda a cada uno a su lugar:
  - `admin` / `empleado` → panel del staff (`/panel`, productos, punto de venta…).
  - `cliente` → su portal **"Mi cuenta"** (`/mi-cuenta`).

Las cuentas de **staff** (admin/empleado) no se autorregistran: las crea un
administrador desde `/usuarios`. Todo vive en una sola tabla (`usuarios`) con
una columna `rol` que decide qué puede ver y hacer cada cuenta.

---

## Funcionalidades

**Punto de venta (staff)**
- Productos: agregar, consultar (buscador + filtro por categoría + orden), editar, eliminar.
- Carga y almacenamiento de imágenes de cada producto.
- Punto de venta con catálogo + carrito, descuento automático de existencias.
- Ventana modal de confirmación antes de registrar cada venta.
- Métodos de pago: Efectivo, Tarjeta, Transferencia o **Saldo de cliente**.
- Historial de ventas con filtros por rango (hoy / semana / mes / todo),
  resumen de ingresos, **exportación a Excel (CSV)** e impresión.

**Cuentas de cliente (saldo y tarjeta de crédito)**
- Cada cliente tiene saldo (a favor o en negativo) y, opcionalmente, una
  **tarjeta de crédito** — solo el administrador puede activarla y elegir su
  límite entre niveles fijos ($10,000 / $20,000 / $30,000 / $50,000 / $100,000).
- Al registrarse, el cliente **verifica su correo con un código de 6 dígitos**.
  Una vez verificado, entra a su portal **"Mi cuenta"** para ver su saldo, su
  crédito disponible y su historial de compras.
- Desde "Mi cuenta", el cliente también puede **comprar directamente** (catálogo
  + carrito + confirmación), pagando con su propio saldo/crédito sin necesitar
  un cajero. Estas compras quedan marcadas con el vendedor "Autoservicio (cliente)"
  en los reportes del staff, para distinguirlas de las ventas hechas en el POS.
- El administrador puede **recargar saldo a un cliente** o a **todos los
  clientes de un solo golpe**, desde `/clientes` (solo muestra cuentas con rol cliente).
- Cada venta pagada y ligada a una cuenta envía **un correo con el ticket de compra**.

**Administración**
- Roles: **admin**, **empleado**, **cliente**. Solo un administrador puede
  agregar, editar, eliminar cuentas de staff y cambiar sus contraseñas (`/usuarios`,
  solo muestra cuentas con rol admin/empleado).
- Modo oscuro (azul, por defecto) y modo claro (acento vino/rojo), con un
  botón en el menú lateral; la preferencia se guarda en el navegador.

---

## Base de datos

- Motor: **MariaDB / MySQL** (incluido en XAMPP).
- Nombre: `pos_extra`
- Tablas: `usuarios` (todas las cuentas — staff y clientes), `categorias`, `productos`, `ventas`, `detalle_ventas`.
- Diagrama entidad–relación: [`docs/diagrama-entidad-relacion.svg`](docs/diagrama-entidad-relacion.svg)
- Esquema SQL, sin datos (para importar en MySQL Workbench): [`docs/esquema-pos_extra.sql`](docs/esquema-pos_extra.sql)
- Base de datos completa con datos de ejemplo (para subir a un hosting): [`docs/pos_extra_COMPLETA.sql`](docs/pos_extra_COMPLETA.sql)
- Datos de ejemplo incluidos: 2 cuentas de staff, 12 cuentas de cliente y
  **~100 ventas** repartidas en los últimos 3 meses (para que los reportes se vean realistas).
- Imágenes de los 12 productos de ejemplo: generadas localmente (sin depender
  de internet ni de marcas registradas) con [`docs/generar-imagenes-demo.php`](docs/generar-imagenes-demo.php).

---

## Correo (códigos de verificación y tickets)

Por defecto el envío de correo está en **modo de prueba** (`MAIL_MAILER=log`
en `.env`): los correos no se envían de verdad, pero su contenido completo
(incluyendo el código de 6 dígitos o el ticket) queda en
`storage/logs/laravel.log` para poder probar el flujo completo sin un SMTP real.

Para enviar correos de verdad, cambia en `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.tudominio.com
MAIL_PORT=587
MAIL_USERNAME=tu_correo
MAIL_PASSWORD=tu_contrasena_o_token_de_aplicacion
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu_correo
MAIL_FROM_NAME="POS Extra"
```
y ejecuta `php artisan config:clear`.

> Si usas Gmail, necesitas una **contraseña de aplicación** (no tu contraseña
> normal) generada en https://myaccount.google.com/apppasswords, lo cual
> requiere tener la verificación en dos pasos activada en esa cuenta.

---

## Instalación local (XAMPP)

1. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
2. Crea la base de datos:
   ```sql
   CREATE DATABASE pos_extra CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Copia `.env.example` a `.env` y ajusta la conexión (ya viene configurado para XAMPP):
   ```
   DB_DATABASE=pos_extra
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Instala dependencias y genera la llave:
   ```bash
   composer install
   php artisan key:generate
   ```
5. Ejecuta migraciones y datos de ejemplo:
   ```bash
   php artisan migrate --seed
   ```
6. Levanta el servidor:
   ```bash
   php artisan serve
   ```
7. Entra a <http://127.0.0.1:8000> (te lleva a `/ingresar`)

### Cuentas de prueba — todas entran por el mismo `/ingresar`
| Correo                         | Contraseña | Rol       | A dónde te manda    |
|---------------------------------|------------|-----------|----------------------|
| `admin@pos.com`                | `password` | admin     | `/panel`            |
| `empleado@pos.com`             | `password` | empleado  | `/panel`            |
| `maria.hernandez@example.com`  | `password` | cliente   | `/mi-cuenta`        |
| `juan.perez@example.com`       | `password` | cliente   | `/mi-cuenta`        |
| `laura.gomez@example.com`      | `password` | cliente   | `/mi-cuenta`        |

---

## Despliegue en Hostinger

Hostinger sirve el sitio desde `public_html`, pero Laravel arranca desde `public/`.
Este proyecto ya está preparado para eso:

- En la **raíz** hay un `.htaccess` y un `index.php` que **reenvían todo a `public/`**.
- Así puedes **subir el proyecto completo dentro de `public_html`** y el sitio
  funcionará: el `index` real sigue viviendo en `public/index.php`.

**Pasos:**
1. Sube el contenido del proyecto dentro de `public_html` (incluida la carpeta `vendor`,
   ya que el hosting compartido no siempre ejecuta `composer`).
2. Crea la base de datos MySQL en el panel de Hostinger e impórtala desde
   `docs/pos_extra_COMPLETA.sql` (PhpMyAdmin → Importar).
3. Edita `.env` en el servidor con los datos de la base de datos de Hostinger
   y, si quieres correos reales, con los datos SMTP (ver sección de Correo arriba).
4. Da permisos de escritura a `storage/` y `public/uploads/`.
5. (Opcional pero recomendado) En hPanel apunta la **raíz del dominio** a
   `public_html/public` para mayor seguridad.

---

## Ramas de Git

| Rama          | Propósito |
|---------------|-----------|
| `master`      | Creación del proyecto y versión terminada (releases). |
| `development` | Todo el desarrollo: cambios de Backend y Frontend. |
| `qa`          | Observaciones y ajustes encontrados en las pruebas. |

---

## Estructura técnica

```
app/Http/Controllers/
  AutenticacionController  → login/logout único (redirige según rol)
  RegistroController       → registro único + verificación de correo
  PortalClienteController  → "Mi cuenta" (saldo, crédito, historial, comprar)
  ProductoController, VentaController, ClienteController, UsuarioController, PanelController

app/Http/Middleware/
  EsAdmin   → solo rol admin (gestión de usuarios de staff)
  EsStaff   → solo rol admin/empleado (panel del staff)
  EsCliente → solo rol cliente (portal "Mi cuenta")

app/Models/Usuario.php → única tabla/modelo de cuentas (staff y clientes)
app/Mail/          → CodigoVerificacionMail, TicketVentaMail
database/migrations/ → esquema de las tablas (en español)
resources/views/
  ingreso.blade.php, registro.blade.php, verificar-correo.blade.php → páginas únicas de acceso
  plantilla.blade.php            → layout del staff
  clientes-portal/                → layout y vistas del portal de clientes
  correos/                         → plantillas de los correos
  components/icono.blade.php      → set de iconos SVG propio (sin emojis)
public/css/app.css  → diseño propio (negro/azul, o blanco/vino en modo claro)
public/uploads/productos → imágenes de productos
docs/               → diagrama ER, exportaciones SQL y generador de imágenes demo
```

> **Nota:** toda la base de datos y el código (clases, columnas, rutas y variables)
> están en español. Todas las cuentas (staff y clientes) viven en la tabla
> `usuarios` y se autentican con la columna `contrasena`; la columna `rol`
> decide a qué sección del sitio entra cada una.

> **Nota técnica:** las imágenes de producto se guardan con `copy()` en vez del
> `UploadedFile::move()` de Laravel, porque dentro de una carpeta sincronizada
> con OneDrive, `is_writable()` de PHP devuelve `false` aunque la escritura sí
> funcione — y `move()` depende de esa comprobación. Si mueves el proyecto fuera
> de OneDrive no hay ningún problema en usar cualquiera de los dos métodos.
