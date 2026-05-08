# 🚀 Guía Rápida de Inicio

## 1. Requisitos Previos

- **PHP 8.0 o superior** 
- **MySQL** (MariaDB)
- **Composer**

## 2. Verificar Instalación

```bash
php -v
mysql --version
composer --version
```

## 3. Instalación (Primera vez)

```bash
# 1. Navegar al directorio del proyecto
cd my-api

# 2. Instalar dependencias de Composer
composer install

# 3. Crear las tablas de base de datos
php setup-db.php
```

## 4. Iniciar el Servidor

### Opción A: Usar PHP built-in server (RECOMENDADO)
```bash
cd my-api
php -S 127.0.0.1:8000 server.php
```

### Opción B: Usar el script serve.php
```bash
cd my-api
php serve.php
```

El servidor estará disponible en: **http://127.0.0.1:8000**

## 5. Probar la API

### Con Postman
1. Abrir Postman
2. Importar el archivo `Postman_Collection.json`
3. Cambiar la URL base a `http://127.0.0.1:8000` si es necesario
4. Ejecutar las solicitudes

### Con cURL
```bash
# Registrar usuario
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","password":"123456"}'

# Iniciar sesión
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"123456"}'
```

## 6. Estructura de Directorios Importante

```
my-api/
├── app/                    ← Código de la aplicación
│   ├── Models/            ← Modelos (User, Task, Category)
│   └── Http/Controllers/  ← Controladores (Auth, Task, Category)
├── routes/api.php         ← Rutas de la API
├── database/
│   └── migrations/        ← Estructura de BD
├── config/sanctum.php     ← Configuración de autenticación
├── public/index.php       ← Entrada de la API
├── setup-db.php           ← Script para crear BD
├── server.php             ← Router para servidor local
├── Postman_Collection.json ← Colección de Postman
└── README.md              ← Documentación completa
```

## 7. Solución de Problemas

### Error: "Connection refused" en base de datos
**Solución**: Asegúrate de que MySQL esté ejecutándose
```bash
# Windows
net start mysql
# o iniciar XAMPP/WAMP

# Linux
sudo service mysql start

# macOS
brew services start mysql
```

### Error: "Port 8000 is already in use"
**Solución**: Usa otro puerto
```bash
php -S 127.0.0.1:8001 -t public server.php
```

### Error: "Class not found"
**Solución**: Regenerar autoloader
```bash
composer dump-autoload
```

### Error de token de autenticación
**Solución**: Asegúrate de incluir el header correcto
```
Authorization: Bearer {TU_TOKEN_AQUI}
```

## 8. Rutas Principales

```
POST   /api/register          ← Registrar usuario
POST   /api/login             ← Iniciar sesión (obtener token)
POST   /api/logout            ← Cerrar sesión
GET    /api/user              ← Obtener usuario actual

GET    /api/tasks             ← Listar tareas
POST   /api/tasks             ← Crear tarea
GET    /api/tasks/{id}        ← Ver tarea
PUT    /api/tasks/{id}        ← Actualizar tarea
DELETE /api/tasks/{id}        ← Eliminar tarea

GET    /api/categories        ← Listar categorías
POST   /api/categories        ← Crear categoría
GET    /api/categories/{id}   ← Ver categoría
PUT    /api/categories/{id}   ← Actualizar categoría
DELETE /api/categories/{id}   ← Eliminar categoría
```

## 9. Archivo .env

El archivo `.env` contiene la configuración de la aplicación:

```env
APP_NAME=Laravel
APP_ENV=local
APP_DEBUG=true
APP_KEY=base64:... (generada automáticamente)

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

## 10. Comandos Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear

# Ver todas las rutas
php artisan route:list

# Crear un usuario de prueba (si se implementa)
php artisan tinker

# Ejecutar migraciones manualmente (si es necesario)
php artisan migrate
```

**Nota**: Algunos comandos `artisan` pueden no funcionar en esta instalación, usa `php setup-db.php` para crear la base de datos en su lugar.

---

## ¡Listo! 🎉

La API debería estar funcionando. Comienza a hacer solicitudes a través de Postman o cURL.

Para más información, consulta [README.md](README.md) y [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
