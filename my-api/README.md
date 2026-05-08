# API REST - Sistema de Gestión de Taques

## 📋 Descripción del Proyecto

API REST completa desarrollada con **Laravel 8** que permite a los usuarios:
- Registrarse e iniciar sesión con autenticación por token (Sanctum)
- Crear, leer, actualizar y eliminar tareas (CRUD)
- Gestionar categorías para las tareas
- Filtrar tareas por categoría
- Paginación y ordenación de tareas
- Control de acceso: cada usuario solo ve sus propias tareas

## 🎯 Niveles Implementados

### ✅ Nivel 1 - APROBADO (5-6)
- [x] API funcional
- [x] Sistema de autenticación con token (Sanctum)
- [x] CRUD completo de tareas
- [x] Control de acceso (cada usuario ve solo sus tareas)
- [x] Validaciones de datos

### ✅ Nivel 2 - NOTABLE (hasta 7)
- [x] Tabla de categorías
- [x] Relación entre tareas y categorías
- [x] Filtrado por categoría

### ✅ Nivel 3 - EXCELENTE (hasta 10)
- [x] Filtrado por categoría: `GET /api/tasks?category_id=1`
- [x] Paginación: `GET /api/tasks?per_page=15`
- [x] Ordenación: `GET /api/tasks?order_by=created_at&order=asc`

## 🏗️ Estructura del Proyecto

```
my-api/
├── app/
│   ├── Models/
│   │   ├── User.php                 # Modelo de usuario con relación a tareas
│   │   ├── Task.php                 # Modelo de tarea
│   │   └── Category.php             # Modelo de categoría
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php   # Registro, login, logout
│   │   │   ├── TaskController.php   # CRUD de tareas
│   │   │   └── CategoryController.php # CRUD de categorías
│   │   └── Kernel.php
│   └── Exceptions/
├── routes/
│   └── api.php                       # Rutas de la API
├── database/
│   ├── migrations/                   # Migraciones de BD
│   └── seeders/
├── Postman_Collection.json           # Colección de Postman
├── API_DOCUMENTATION.md              # Documentación detallada
└── README.md
```

## 🗄️ Base de Datos

### Tabla: users
- `id` (PK)
- `name` (string)
- `email` (string, unique)
- `password` (string)
- `email_verified_at` (timestamp, nullable)
- `remember_token` (string, nullable)
- `created_at`, `updated_at`

### Tabla: tasks
- `id` (PK)
- `user_id` (FK → users)
- `category_id` (FK → categories, nullable)
- `name` (string)
- `comment` (text, nullable)
- `created_at`, `updated_at`

### Tabla: categories
- `id` (PK)
- `name` (string)
- `description` (text, nullable)
- `created_at`, `updated_at`

### Tabla: personal_access_tokens
- Generada automáticamente por Sanctum para los tokens

## 🔐 Autenticación

La API utiliza **Laravel Sanctum** para autenticación basada en tokens:

1. **Registro**: `POST /api/register`
2. **Login**: `POST /api/login` → devuelve token
3. **Usar el token**: En el header: `Authorization: Bearer {TOKEN}`
4. **Logout**: `POST /api/logout`

## 📡 Endpoints

### 🔓 Públicos (Sin autenticación)

#### Registro
```
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "123456"
}

Respuesta (201):
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": { ... },
    "token": "abc123..."
  }
}
```

#### Login
```
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "123456"
}

Respuesta (200):
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": { ... },
    "token": "abc123..."
  }
}
```

### 🔒 Protegidos (Requieren autenticación)

#### Obtener usuario actual
```
GET /api/user
Authorization: Bearer {TOKEN}

Respuesta (200):
{
  "success": true,
  "data": { ... }
}
```

#### Logout
```
POST /api/logout
Authorization: Bearer {TOKEN}

Respuesta (200):
{
  "success": true,
  "message": "Logout successful"
}
```

### 📝 Tareas (CRUD)

#### Listar tareas
```
GET /api/tasks
GET /api/tasks?per_page=10&page=1
GET /api/tasks?category_id=1
GET /api/tasks?order_by=created_at&order=asc
Authorization: Bearer {TOKEN}

Respuesta (200):
{
  "success": true,
  "data": [ ... ],
  "pagination": {
    "total": 25,
    "per_page": 15,
    "current_page": 1,
    "last_page": 2
  }
}
```

#### Crear tarea
```
POST /api/tasks
Authorization: Bearer {TOKEN}
Content-Type: application/json

{
  "name": "Completar proyecto",
  "comment": "Terminar la API",
  "category_id": 1
}

Respuesta (201):
{
  "success": true,
  "message": "Task created successfully",
  "data": { ... }
}
```

#### Obtener una tarea
```
GET /api/tasks/{id}
Authorization: Bearer {TOKEN}

Respuesta (200):
{
  "success": true,
  "data": { ... }
}
```

#### Actualizar tarea
```
PUT /api/tasks/{id}
Authorization: Bearer {TOKEN}
Content-Type: application/json

{
  "name": "Nueva descripción",
  "comment": "Actualizado",
  "category_id": 2
}

Respuesta (200):
{
  "success": true,
  "message": "Task updated successfully",
  "data": { ... }
}
```

#### Eliminar tarea
```
DELETE /api/tasks/{id}
Authorization: Bearer {TOKEN}

Respuesta (200):
{
  "success": true,
  "message": "Task deleted successfully"
}
```

### 📂 Categorías

#### Listar categorías
```
GET /api/categories
Authorization: Bearer {TOKEN}
```

#### Crear categoría
```
POST /api/categories
Authorization: Bearer {TOKEN}
Content-Type: application/json

{
  "name": "Trabajo",
  "description": "Tareas de trabajo"
}
```

#### Actualizar categoría
```
PUT /api/categories/{id}
Authorization: Bearer {TOKEN}
Content-Type: application/json

{
  "name": "Personal",
  "description": "Tareas personales"
}
```

#### Eliminar categoría
```
DELETE /api/categories/{id}
Authorization: Bearer {TOKEN}
```

## 🚀 Cómo Ejecutar

### Requisitos
- PHP 8.0+
- MySQL
- Composer

### Instalación

1. **Clonar el proyecto**
```bash
cd my-api
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar la base de datos** (automático)
```bash
php setup-db.php
```

4. **Iniciar el servidor**
```bash
php -S 127.0.0.1:8000 server.php
```

O usar el archivo serve.php:
```bash
php serve.php
```

La API estará disponible en: `http://127.0.0.1:8000`

## 🧪 Pruebas con Postman

1. Importar el archivo `Postman_Collection.json` en Postman
2. Cambiar las URLs si es necesario (por defecto: `http://127.0.0.1:8000`)
3. Ejecutar los endpoints:
   - Primero: Registrar un usuario
   - Segundo: Obtener el token de login
   - Tercero: Usar el token en las solicitudes protegidas

## ✅ Validaciones

### Usuario
- `name`: Requerido, string, máx 255 caracteres
- `email`: Requerido, email válido, único
- `password`: Requerido, mínimo 6 caracteres

### Tarea
- `name`: Requerido, string, máx 255 caracteres
- `comment`: Opcional, string
- `category_id`: Opcional, debe existir en categorías

### Categoría
- `name`: Requerido, string, máx 255 caracteres, único
- `description`: Opcional, string

## 🔒 Seguridad

- ✅ Autenticación por token (Sanctum)
- ✅ Validación de datos en entrada
- ✅ Control de acceso: solo el propietario puede ver/editar sus tareas
- ✅ Contraseñas hasheadas con bcrypt
- ✅ Errores manejados y respuestas JSON consistentes

## 📊 Respuestas de Error

Todos los errores tienen el formato:
```json
{
  "success": false,
  "message": "Descripción del error",
  "errors": { } // Opcional, contiene detalles de validación
}
```

### Códigos HTTP utilizados
- `200`: OK
- `201`: Creado
- `400`: Solicitud inválida
- `401`: No autorizado
- `403`: Acceso prohibido
- `404`: No encontrado
- `422`: Validación fallida
- `500`: Error del servidor

## 🔄 Filtros, Paginación y Ordenación

Ejemplos de uso:

```bash
# Filtrar por categoría
GET /api/tasks?category_id=1

# Paginación
GET /api/tasks?per_page=10&page=2

# Ordenación
GET /api/tasks?order_by=created_at&order=asc
GET /api/tasks?order_by=name&order=desc

# Combinado
GET /api/tasks?category_id=1&per_page=10&order_by=created_at&order=desc
```

## 📁 Archivos Importantes

- [routes/api.php](routes/api.php) - Definición de rutas
- [app/Http/Controllers/AuthController.php](app/Http/Controllers/AuthController.php) - Autenticación
- [app/Http/Controllers/TaskController.php](app/Http/Controllers/TaskController.php) - CRUD de tareas
- [app/Models/User.php](app/Models/User.php) - Modelo de usuario
- [app/Models/Task.php](app/Models/Task.php) - Modelo de tarea
- [app/Models/Category.php](app/Models/Category.php) - Modelo de categoría
- [Postman_Collection.json](Postman_Collection.json) - Colección de Postman

## 📄 Licencia

Este proyecto está bajo la licencia MIT.

