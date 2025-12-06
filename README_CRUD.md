# Sistema CRUD - Clientes y Pagos

Sistema de gestión de clientes y pagos desarrollado con Laravel 12 y Oracle Database.

## Características

- ✅ CRUD completo para Clientes
- ✅ CRUD completo para Pagos
- ✅ Relación entre Clientes y Pagos
- ✅ Interfaz moderna con Tailwind CSS
- ✅ Validación de formularios
- ✅ Registro automático de dirección IP en pagos
- ✅ Paginación en listados

## Estructura de Base de Datos

### Tabla: `clientes`
- `cedula` (VARCHAR 20) - PRIMARY KEY
- `correo` (VARCHAR 100)
- `nombres` (VARCHAR 200)
- `direccion` (VARCHAR 500) - Opcional
- `telefono` (VARCHAR 20) - Opcional
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

### Tabla: `pagos`
- `id` (BIGINT) - PRIMARY KEY, AUTO_INCREMENT
- `cedula` (VARCHAR 20) - FOREIGN KEY -> clientes.cedula
- `pago_mensual` (DECIMAL 10,2) - Cuota de pago
- `fecha_pago` (DATE)
- `direccion_ip` (VARCHAR 45) - Dirección IP del cliente
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

## Requisitos Previos

- PHP 8.2 o superior
- Composer
- Oracle Database (o cualquier base de datos compatible)
- Extensión PHP OCI8 (para Oracle)
- Node.js y NPM (para compilar assets)

## Instalación

1. **Clonar o descomprimir el proyecto**

2. **Instalar dependencias de PHP:**
   ```bash
   composer install
   ```

3. **Instalar dependencias de Node:**
   ```bash
   npm install
   ```

4. **Configurar el archivo .env:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configurar la conexión a Oracle en .env:**
   ```env
   DB_CONNECTION=oracle
   DB_HOST=localhost
   DB_PORT=1521
   DB_DATABASE=xe
   DB_USERNAME=tu_usuario
   DB_PASSWORD=tu_contraseña
   ```

6. **Ejecutar migraciones:**
   ```bash
   php artisan migrate
   ```

7. **Compilar assets (opcional, para desarrollo):**
   ```bash
   npm run dev
   ```
   O para producción:
   ```bash
   npm run build
   ```

8. **Iniciar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```

   El sistema estará disponible en: `http://localhost:8000`

## Uso

### Clientes

- **Listar clientes:** `/clientes`
- **Crear cliente:** `/clientes/create`
- **Ver cliente:** `/clientes/{cedula}`
- **Editar cliente:** `/clientes/{cedula}/edit`
- **Eliminar cliente:** Botón eliminar en la lista (con confirmación)

### Pagos

- **Listar pagos:** `/pagos`
- **Crear pago:** `/pagos/create`
- **Ver pago:** `/pagos/{id}`
- **Editar pago:** `/pagos/{id}/edit`
- **Eliminar pago:** Botón eliminar en la lista (con confirmación)

## Características Técnicas

### Modelos

- **Cliente:** Modelo con clave primaria personalizada (cedula)
- **Pago:** Modelo con relación belongsTo a Cliente

### Controladores

- **ClienteController:** CRUD completo con validación
- **PagoController:** CRUD completo con captura automática de IP

### Vistas

- Layout base con navegación
- Vistas responsive con Tailwind CSS
- Mensajes de éxito y error
- Validación en frontend y backend

## Notas Importantes

1. **Clave Primaria Personalizada:** La tabla `clientes` usa `cedula` como clave primaria (no autoincremental)

2. **Dirección IP:** Se captura automáticamente al crear o actualizar un pago usando `$request->ip()`

3. **Relaciones:** 
   - Un Cliente puede tener muchos Pagos
   - Un Pago pertenece a un Cliente

4. **Validaciones:**
   - Cédula única en clientes
   - Correo válido
   - Campos requeridos marcados con *
   - Validación de existencia de cliente al crear pago

## Estructura de Archivos

```
app/
├── Http/
│   └── Controllers/
│       ├── ClienteController.php
│       └── PagoController.php
└── Models/
    ├── Cliente.php
    └── Pago.php

database/
└── migrations/
    ├── 2024_01_01_000001_create_clientes_table.php
    └── 2024_01_01_000002_create_pagos_table.php

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── clientes/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── show.blade.php
    └── pagos/
        ├── index.blade.php
        ├── create.blade.php
        ├── edit.blade.php
        └── show.blade.php

routes/
└── web.php
```

## Desarrollo

Este proyecto fue desarrollado siguiendo las mejores prácticas de Laravel:
- Convenciones de nombres
- Separación de responsabilidades
- Validación de datos
- Relaciones Eloquent
- Vistas Blade con componentes reutilizables

## Autor

Desarrollado como proyecto CRUD completo con Laravel y Oracle Database.

