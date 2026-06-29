# 🛒 POS Extra — Punto de Venta (Laravel 9)

Sistema web de **punto de venta** con autenticación, gestión de productos con
imágenes y registro de ventas con confirmación mediante ventana modal.
Construido con **Laravel 9 + MariaDB** y un diseño limpio inspirado en Apple.

---

## ✨ Funcionalidades

- 🔐 **Acceso con usuario y contraseña** (solo usuarios autenticados entran).
- 📦 **Productos**: agregar, consultar (con buscador), editar y eliminar.
- 🖼️ **Carga y almacenamiento de imágenes** de cada producto.
- 🔄 Al registrar un producto, **la tabla de productos se actualiza automáticamente**.
- 🛒 **Punto de venta**: catálogo + carrito, descuento automático de stock.
- ✅ **ModalView de confirmación** antes de registrar cada venta.
- 🧾 Historial de ventas y ticket/comprobante imprimible.
- 📊 Panel de inicio con métricas (ingresos del día, ventas, bajo stock).

---

## 🗄️ Base de datos

- Motor: **MariaDB / MySQL** (incluido en XAMPP).
- Nombre: `pos_extra`
- Tablas: `usuarios`, `categorias`, `productos`, `ventas`, `detalle_ventas`.
- Diagrama entidad–relación: [`docs/diagrama-entidad-relacion.svg`](docs/diagrama-entidad-relacion.svg)
- Esquema SQL (para MySQL Workbench): [`docs/esquema-pos_extra.sql`](docs/esquema-pos_extra.sql)

---

## 🚀 Instalación local (XAMPP)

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
7. Entra a <http://127.0.0.1:8000>

### 👤 Usuario de prueba
| Correo          | Contraseña |
|-----------------|------------|
| `admin@pos.com` | `password` |

---

## 🌐 Despliegue en Hostinger

Hostinger sirve el sitio desde `public_html`, pero Laravel arranca desde `public/`.
Este proyecto ya está preparado para eso:

- En la **raíz** hay un `.htaccess` y un `index.php` que **reenvían todo a `public/`**.
- Así puedes **subir el proyecto completo dentro de `public_html`** y el sitio
  funcionará: el `index` real sigue viviendo en `public/index.php`.

**Pasos:**
1. Sube el contenido del proyecto dentro de `public_html` (incluida la carpeta `vendor`,
   ya que el hosting compartido no siempre ejecuta `composer`).
2. Crea la base de datos MySQL en el panel de Hostinger e impórtala desde
   `docs/esquema-pos_extra.sql`.
3. Edita `.env` en el servidor con los datos de la base de datos de Hostinger.
4. Da permisos de escritura a `storage/` y `public/uploads/`.
5. (Opcional pero recomendado) En hPanel apunta la **raíz del dominio** a
   `public_html/public` para mayor seguridad.

---

## 🌿 Ramas de Git

| Rama          | Propósito |
|---------------|-----------|
| `master`      | Creación del proyecto y versión terminada (releases). |
| `development` | Todo el desarrollo: cambios de Backend y Frontend. |
| `qa`          | Observaciones y ajustes encontrados en las pruebas. |

---

## 🧱 Estructura técnica

```
app/Http/Controllers/    → AutenticacionController, ProductoController, VentaController, PanelController
app/Models/              → Producto, Categoria, Venta, DetalleVenta, Usuario
database/migrations/     → esquema de las tablas (en español)
resources/views/         → vistas Blade (plantilla, ingreso, productos, ventas)
public/css/app.css       → diseño tipo Apple
public/uploads/productos → imágenes de productos
docs/                    → diagrama ER y esquema SQL
```

> **Nota:** toda la base de datos y el código (clases, columnas, rutas y variables)
> están en español. El usuario se autentica con la columna `contrasena`.
