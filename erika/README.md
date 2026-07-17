# Sistema de Pedidos — Erika Lagos (versión PHP + MySQL)

Versión simplificada del sistema original. Se eliminó **Node.js** (la API en Express)
y **Angular/Ionic** (el frontend). Ahora todo es **una sola aplicación PHP** que se
conecta directamente a **MySQL**. No se necesita compilar nada ni instalar paquetes.

## Qué incluye

- **Productos**: listar, buscar, crear, editar y eliminar.
- **Clientes**: listar, buscar, crear, editar y eliminar.
- **Categorías**: listar, crear y eliminar.
- **Pedidos**: listar, buscar, crear y eliminar (cliente + producto + cantidad).

## Requisitos

- **XAMPP** (incluye Apache + MySQL/MariaDB + PHP). Nada más.

## Instalación (paso a paso)

1. **Copia la carpeta** `erika-pedidos` dentro de la carpeta `htdocs` de XAMPP.
   - Windows: `C:\xampp\htdocs\erika-pedidos`

2. **Inicia XAMPP**: abre el panel de control y arranca **Apache** y **MySQL**.

3. **Crea la base de datos**:
   - Abre `http://localhost/phpmyadmin`
   - Pestaña **Importar** → elige el archivo `sql/bdmovil.sql` → **Continuar**.
   - Esto crea la base `BDMovilII` con sus tablas y datos de ejemplo.

4. **Revisa la conexión** (solo si cambiaste la contraseña de MySQL):
   - Abre `config/db.php` y ajusta `$user` / `$pass`.
   - En XAMPP por defecto el usuario es `root` y la contraseña está vacía.

5. **Abre la aplicación**:
   - `http://localhost/erika-pedidos/`

## Estructura

```
erika-pedidos/
├── index.php              Panel principal (conteos)
├── productos.php          Lista de productos
├── producto_form.php      Crear / editar producto
├── producto_eliminar.php  Eliminar producto
├── clientes.php           Lista de clientes
├── cliente_form.php       Crear / editar cliente
├── cliente_eliminar.php   Eliminar cliente
├── categorias.php         Lista + alta de categorías
├── categoria_eliminar.php Eliminar categoría
├── pedidos.php            Lista de pedidos
├── pedido_form.php        Crear pedido
├── pedido_eliminar.php    Eliminar pedido
├── config/db.php          Conexión a MySQL (PDO)
├── includes/              Cabecera y pie comunes
├── assets/                Estilos (CSS) y JS (búsqueda/confirmar)
└── sql/bdmovil.sql        Script de la base de datos
```

## Notas

- Las consultas usan **sentencias preparadas (PDO)** para evitar inyección SQL.
- Ya **no se usan procedimientos almacenados**: las consultas van directo en cada página,
  lo que hace el sistema más fácil de leer y mantener.
- El precio se muestra en Lempiras (L.).
