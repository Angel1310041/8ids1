# Práctica: Módulo de Almacenes

## Archivos Creados

### 1. Migración
- **Archivo**: `database/migrations/2026_01_28_000000_create_almacen_table.php`
- **Tabla**: `almacens`
- **Campos**: 
  - `id` (Primary Key)
  - `codigo` (String, Unique)
  - `nombre` (String)
  - `timestamps` (created_at, updated_at)

### 2. Modelo
- **Archivo**: `app/Models/Almacen.php`
- **Clase**: `Almacen`
- **Fillable**: codigo, nombre

### 3. Controlador
- **Archivo**: `app/Http/Controllers/AlmacenController.php`
- **Métodos**:
  - `index()` - Listar todos los almacenes
  - `create()` - Mostrar formulario crear
  - `store()` - Guardar nuevo o editar existente
  - `edit()` - Mostrar formulario editar
  - `destroy()` - Eliminar almacén

### 4. Vistas
- **index.blade.php** - Listado de almacenes con tabla
- **create.blade.php** - Formulario para crear/editar almacén

### 5. Rutas
Se agregaron las siguientes rutas en `routes/web.php`:
- GET `/almacen` - Listar (nombre: almacen)
- GET `/almacen/crear` - Crear (nombre: almacen.crear)
- POST `/almacen/guardar` - Guardar (nombre: almacen.guardar)
- GET `/almacen/editar/{id}` - Editar (nombre: almacen.editar)
- DELETE `/almacen/eliminar/{id}` - Eliminar (nombre: almacen.eliminar)

### 6. Menú
Se actualizó `resources/views/layouts/app.blade.php` para agregar:
- Enlace a "Almacenes"
- Enlace a "Productos"

## Pasos para Ejecutar

1. **Ejecutar la migración**:
   ```bash
   php artisan migrate
   ```

2. **Acceder a la aplicación**:
   - Inicia sesión en la aplicación
   - Haz clic en "Almacenes" en el menú
   - Verás el listado (vacío inicialmente)

3. **Crear un almacén**:
   - Haz clic en "Nuevo Almacén"
   - Completa los campos: Código y Nombre
   - Haz clic en "Guardar"

4. **Editar un almacén**:
   - En el listado, haz clic en "Editar"
   - Modifica los datos
   - Haz clic en "Guardar"

5. **Eliminar un almacén**:
   - En el listado, haz clic en "Eliminar"
   - Confirma la acción

## Características Incluidas

✅ Migración con campos solicitados
✅ Modelo con fillable
✅ Controlador CRUD completo
✅ Vistas responsivas con Bootstrap
✅ Rutas REST
✅ Menú integrado en el layout
✅ Validación en vistas
✅ Confirmación de eliminación
✅ Formato profesional con iconos FontAwesome
