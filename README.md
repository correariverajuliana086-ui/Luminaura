# Luminaura

Luminaura es una tienda online de cosmetica de lujo desarrollada con PHP, MySQL, HTML y Tailwind CSS. La aplicacion usa renderizado en servidor y sesiones PHP para gestionar la navegacion, el carrito, la autenticacion y las notificaciones.

## Que incluye la pagina

### Inicio: `index.php`

Es la portada del Atelier. Muestra la identidad visual de Luminaura, productos de edicion limitada, productos destacados y accesos al catalogo. Los productos se cargan desde MySQL y, si la base de datos no esta disponible, desde el catalogo simulado de la sesion.

### Colecciones: `catalog.php`

Permite explorar todos los productos disponibles. Incluye:

- Busqueda por nombre, subtitulo o descripcion mediante el parametro `q`.
- Filtros por categoria: rostro, labios, ojos y brochas.
- Tarjetas con imagen, nombre, subtitulo, precio y etiquetas de edicion limitada o producto destacado.
- Acceso a la ficha individual de cada producto.

### Ficha de producto: `product.php`

Presenta la informacion completa de una creacion:

- Imagen, nombre, categoria, precio y descripcion.
- Selector de tonos cuando el producto tiene variantes.
- Ingredientes, instrucciones de aplicacion y descripcion del proceso de elaboracion.
- Selector de cantidad, anadir al carrito y agregar o quitar de favoritos.

El carrito se guarda en la sesion y cada combinacion de producto y tono se maneja como un articulo independiente.

### Carrito y compra: `cart.php`

Permite revisar y modificar la seleccion antes de comprar:

- Ver productos, tonos, cantidades y subtotales.
- Cambiar cantidades entre 1 y 10 unidades.
- Eliminar articulos.
- Calcular subtotal, impuesto del 8 %, envio y total.
- Aplicar envio gratuito a partir de `$150`; en pedidos inferiores se calcula un envio de `$15`.
- Completar los datos de entrega y crear un pedido con estado `pendiente`.

La compra puede realizarse como invitado o como usuario autenticado. Despues de finalizar, el carrito se vacia y el pedido aparece en el perfil cuando existe una cuenta asociada.

### Atelier Club: `profile.php`

Es el area de cuenta de los clientes. Incluye:

- Inicio de sesion y cierre de sesion.
- Registro de nuevos usuarios con contrasena cifrada mediante `password_hash` cuando se usa MySQL.
- Edicion del nombre del perfil.
- Historial de pedidos y detalle de sus productos.
- Estado del pedido, mensajeria y codigo de seguimiento cuando el administrador lo envia.
- Lista de productos favoritos.

Los usuarios nuevos se crean con el rol `standard` y no tienen acceso al panel administrativo.

### Panel administrativo: `admin.php`

Solo pueden acceder los usuarios con el rol `admin`. El panel tiene tres secciones:

**Productos**

- Crear productos nuevos.
- Editar nombre, categoria, precio, imagen, descripcion, ingredientes, aplicacion y datos de elaboracion.
- Marcar productos como edicion limitada o destacados.
- Crear tonos predeterminados para productos nuevos.
- Eliminar productos y sus tonos relacionados.

**Usuarios**

- Consultar usuarios registrados.
- Activar o desactivar cuentas.
- Cambiar el rol entre `standard` y `admin`.

**Pedidos**

- Consultar pedidos y sus articulos.
- Aceptar pedidos pendientes.
- Marcar pedidos como enviados.
- Registrar la empresa de mensajeria y el codigo de seguimiento.

## Navegacion y componentes compartidos

- `header.php` contiene la navegacion responsive, buscador, contador del carrito, acceso al perfil, menu movil y mensajes flash.
- `footer.php` contiene el pie de pagina y el formulario visual de suscripcion al boletin.
- La interfaz usa Tailwind CSS mediante CDN, Lucide Icons y las tipografias Inter, Playfair Display y JetBrains Mono mediante Google Fonts.
- Las imagenes de los productos se cargan desde URLs externas definidas en la base de datos.

## Persistencia de datos

La aplicacion intenta conectarse a MySQL mediante PDO usando los valores de `config.php`.

Cuando la conexion funciona, los datos se guardan en estas tablas:

| Tabla | Funcion |
| --- | --- |
| `users` | Cuentas, roles y estado activo |
| `products` | Catalogo y especificaciones de productos |
| `shades` | Tonos asociados a cada producto |
| `orders` | Datos de entrega, importes y estado de cada pedido |
| `order_items` | Productos, tonos, cantidades y precios de cada pedido |
| `favorites` | Relacion entre usuarios y productos favoritos |

Si MySQL no esta disponible, `config.php` y las paginas usan datos simulados en `$_SESSION`. Este modo sirve para probar la interfaz y el flujo basico, pero los cambios solo duran mientras exista la sesion del navegador y no deben utilizarse como almacenamiento de produccion.

## Instalacion con XAMPP

### Requisitos

- XAMPP con Apache, PHP y MySQL.
- PHP con las extensiones PDO y `pdo_mysql` habilitadas.
- Un navegador moderno con acceso a Internet para cargar Tailwind, iconos, fuentes e imagenes externas.

### Pasos

1. Copia la carpeta del proyecto en `C:\xampp\htdocs\Luminaura`.
2. Abre el panel de XAMPP e inicia **Apache** y **MySQL**.
3. En phpMyAdmin crea una base de datos llamada `luminaura`.
4. Importa `schema.sql` en esa base de datos. El archivo crea las tablas, los productos iniciales, los tonos, usuarios de prueba, un pedido y favoritos.
5. Comprueba las credenciales en `config.php`:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_PORT', '3306');
   define('DB_NAME', 'luminaura');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

6. Abre la aplicacion en [http://localhost/Luminaura/index.php](http://localhost/Luminaura/index.php).

Si no se configura MySQL, la pagina mostrara un aviso de entorno local y activara el modo simulado automaticamente.

## Usuarios de prueba

Estas cuentas vienen incluidas en `schema.sql`:

| Rol | Correo | Contrasena |
| --- | --- | --- |
| Administrador | `admin@atelier.com` | `admin123` |
| Usuario estandar | `juliana@atelier.com` | `user123` |

Las contrasenas de la semilla estan almacenadas como hashes bcrypt. Las credenciales anteriores son solo para desarrollo local; deben cambiarse antes de publicar la aplicacion.

## Estructura del proyecto

```text
Luminaura/
├── index.php       # Portada y productos destacados
├── catalog.php     # Catalogo, busqueda y filtros
├── product.php     # Detalle, tonos, favoritos y carrito
├── cart.php        # Carrito, calculos y checkout
├── profile.php     # Login, registro, perfil e historial
├── admin.php       # Gestion de productos, usuarios y pedidos
├── config.php      # Sesiones, PDO, helpers y modo simulado
├── header.php      # Cabecera, navegacion y alertas
├── footer.php      # Pie de pagina
├── logout.php      # Cierre de sesion
└── schema.sql      # Esquema y datos iniciales de MySQL
```

## Notas de desarrollo

- Los precios se muestran con formato de dolares mediante `formatPrice()`.
- El sistema usa consultas preparadas PDO para las operaciones principales de MySQL.
- La aplicacion esta pensada para desarrollo local. Antes de usarla en produccion conviene proteger las credenciales, activar HTTPS, revisar validaciones y CSRF, y sustituir las imagenes y recursos externos por una estrategia controlada.
