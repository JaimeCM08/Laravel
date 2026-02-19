# laravelProyect

## Descripción
Aplicación web en Laravel para gestionar:

- Clientes
- Productos
- Empleados
- Inventario

## Estado actual (Segunda entrega)
Se incorporaron las siguientes funcionalidades:

### 1) Plugin externo: DataTables
- Se habilitó DataTables en las vistas index para búsqueda, ordenamiento y mejor navegación visual.

### 2) Paginación en index
- Los listados principales usan paginación desde backend (Laravel paginate).
- La paginación se muestra con estilo Bootstrap y centrada para mejorar presentación.

### 3) Subida de imágenes
- Clientes: carga de foto.
- Productos: carga de foto.
- Se guarda en disco public y se visualiza en index/show/edit.

### 4) Subida y gestión de archivos
- Productos: carga de ficha técnica en PDF.
- Se permite reemplazo del archivo y eliminación física al borrar el producto.

### 5) Roles y permisos
- Roles disponibles:
	- admin
	- usuario
- Registro de usuarios nuevos: rol usuario por defecto.
- Las rutas de eliminación (DELETE) están protegidas con middleware admin.
- En las vistas, el botón Eliminar solo se muestra para usuarios admin.

## Requisitos
- PHP 8.1 o superior
- Composer
- Node.js 16+ y NPM
- MySQL o MariaDB
- XAMPP/WAMP/Laragon o equivalente

## Instalación
1. Clonar repositorio

```bash
git clone <repo-url>
cd laravelProyect
```

2. Instalar dependencias y preparar entorno

```bash
composer install
cp .env.example .env
php artisan key:generate
```

3. Configurar base de datos en .env

4. Ejecutar migraciones y seeders

```bash
php artisan migrate
php artisan db:seed
```

5. Crear enlace simbólico para archivos subidos

```bash
php artisan storage:link
```

6. Instalar frontend y compilar assets

```bash
npm install
npm run dev
```

7. Ejecutar aplicación

```bash
php artisan serve
```

> Si usas XAMPP con Apache, apunta el DocumentRoot a la carpeta public.

## Usuario de prueba
Si ejecutas php artisan db:seed, se crea:

- Email: test@example.com
- Rol: admin

## Estructura funcional principal
- Módulo Clientes: CRUD + foto + paginación + DataTables
- Módulo Productos: CRUD + foto + PDF + paginación + DataTables
- Módulo Empleados: CRUD + paginación + DataTables
- Módulo Inventario: CRUD + paginación + DataTables

## Notas
- Los archivos se almacenan en storage/app/public.
- Se acceden públicamente desde /storage gracias a storage:link.
- El control de permisos de eliminación se aplica tanto en backend como en frontend.
