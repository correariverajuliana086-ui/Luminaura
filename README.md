# Luminaura Cosmetics — Versión PHP & MySQL 💄

Bienvenido a la versión de alta costura de **Luminaura** implementada 100% en **PHP y MySQL**. Esta carpeta contiene un port completo que replica toda la funcionalidad visual y de negocio de la aplicación original en React, utilizando un enfoque clásico de renderizado en servidor.

---

## 🌟 Características de la Versión PHP

1. **Gestión de Sesión Completa**: El inicio de sesión, registro, perfiles, carrito de compras y favoritos se guardan del lado del servidor de forma robusta.
2. **Doble Capa de Persistencia (Resiliencia Extrema)**:
   - **Modo MySQL**: Cuando configuras tus credenciales de base de datos, la aplicación almacena y sincroniza toda la información en las tablas relacionales.
   - **Modo Simulación (Sesión Fallback)**: Si no has configurado MySQL todavía o tu servidor local no tiene una base de datos activa, **la aplicación simula dinámicamente un motor de base de datos en memoria (`$_SESSION`)**. ¡Puedes registrarte, comprar, cambiar roles de usuario y despachar pedidos en el panel de control inmediatamente sin tocar una línea de código!
3. **Roles de Usuario Reales**:
   - **Usuario Estándar (`standard`)**: Realiza compras, añade productos a favoritos y consulta su historial de pedidos en tiempo real en su portal privado.
   - **Administrador (`admin`)**: Acceso exclusivo al panel de control `/admin.php` para crear, editar o eliminar productos; activar o desactivar usuarios y modificar sus roles; aceptar compras y coordinar envíos (agregando mensajería premium y códigos de tracking).
4. **Diseño Visual de Lujo**: Utiliza los mismos colores, tipografías editoriales (`Cinzel`, `Inter`, `JetBrains Mono`) y animaciones sutiles a través de Tailwind CSS y Lucide Icons.

---

## 📂 Estructura de Archivos del Port

*   `schema.sql`: Estructura relacional de la base de datos (tablas `users`, `products`, `shades`, `orders`, `order_items`, `favorites`) precargada con datos semilla de alta gama.
*   `config.php`: Archivo central de inicialización. Gestiona la conexión PDO segura, controla el estado de autenticación y maneja los datos simulados por sesión.
*   `header.php`: Barra de navegación responsive, logotipo de alta costura, sistema de notificaciones flash ("toast") y menú desplegable inteligente.
*   `footer.php`: Pie de página de marca con suscripción simulada a boletines e inyección de la librería de iconos Lucide.
*   `index.php`: Página de inicio cinematográfica con banners, carruseles de edición limitada y secciones destacadas.
*   `catalog.php`: Colecciones del Atelier con filtros interactivos por categoría y buscador de productos integrado.
*   `product.php`: Ficha técnica interactiva del cosmético con selector de tonos de color vivo, aplicación recomendada, ingredientes y botón de añadir al carrito.
*   `cart.php`: Bolsa de compras con cálculo dinámico de impuestos e importes de envío premium, junto al formulario de checkout de compra.
*   `profile.php`: Portal privado para socios del "Atelier Club VIP". Muestra el estatus de socio, historial de pedidos, seguimiento de mensajerías y lista de favoritos guardados.
*   `admin.php`: Centro de control administrativo premium con tres espacios de trabajo independientes (Productos, Usuarios, Pedidos).

---

## 🛠️ Instrucciones de Instalación Local

### Paso 1: Configurar la Base de Datos MySQL
1. Inicie su servidor MySQL (usando XAMPP, MAMP, WampServer o contenedores de Docker).
2. Cree una base de datos vacía, por ejemplo, `luminaura`:
   ```sql
   CREATE DATABASE luminaura CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Importe el archivo `schema.sql` en su base de datos recién creada para estructurar las tablas y cargar las creaciones iniciales del atelier:
   ```bash
   mysql -u tu_usuario -p luminaura < schema.sql
   ```

### Paso 2: Configurar las Credenciales en PHP
Abra el archivo `config.php` y configure los datos de conexión según su servidor local:

```php
// --- CONFIGURACIÓN DE CONEXIÓN MYSQL (PDO) ---
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'luminaura');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Paso 3: Lanzar la Aplicación
Coloque la carpeta en el directorio raíz de su servidor web local (por ejemplo `htdocs` en XAMPP o `/var/www/html` en Apache) y navegue a:
```text
http://localhost/Luminaura/index.php
```

---

## 🔑 Credenciales por Defecto de Prueba

Para facilitarle la inspección inmediata, la base de datos se precarga con los siguientes perfiles de prueba (válidos tanto en modo de conexión MySQL como en modo Simulación):

| Rol | Correo Electrónico | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `admin@atelier.com` | `admin123` |
| **Socio VIP Estándar** | `juliana@atelier.com` | `user123` |

---
*Diseñado con meticuloso detalle para emular la estética de la alta cosmética contemporánea.*
