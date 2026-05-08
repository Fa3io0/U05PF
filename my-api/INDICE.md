# 🎯 ÍNDICE - Proyecto API REST de Gestión de Tareas

## 📚 Bienvenido

Este proyecto contiene una **API REST completa** desarrollada con **Laravel 8** que permite gestionar tareas con autenticación por token.

---

## 📖 Documentación (en orden de lectura)

### 1️⃣ **COMIENZA AQUÍ**: [QUICKSTART.md](QUICKSTART.md)
   - Instrucciones rápidas de instalación
   - Cómo iniciar el servidor
   - Primeros pasos para probar la API
   - **Tiempo de lectura**: 5 minutos

### 2️⃣ **CONFIGURAR POSTMAN**: [POSTMAN_SETUP.md](POSTMAN_SETUP.md)
   - Cómo importar la colección de Postman
   - Cómo configurar autenticación
   - Flujo completo de prueba
   - **Tiempo de lectura**: 10 minutos

### 3️⃣ **DOCUMENTACIÓN COMPLETA**: [README.md](README.md)
   - Descripción detallada del proyecto
   - Estructura de la base de datos
   - Todos los endpoints con ejemplos
   - Validaciones implementadas
   - **Tiempo de lectura**: 15 minutos

### 4️⃣ **EJEMPLOS CON CURL**: [CURL_EXAMPLES.md](CURL_EXAMPLES.md)
   - Ejemplos prácticos usando curl
   - Casos de error
   - Flujo completo de ejemplo
   - Script de prueba completo
   - **Tiempo de lectura**: 10 minutos

### 5️⃣ **DOCUMENTACIÓN TÉCNICA**: [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
   - Detalles técnicos en profundidad
   - Validaciones detalladas
   - Manejo de errores
   - Características de seguridad
   - **Tiempo de lectura**: 20 minutos

### 6️⃣ **RESUMEN DE ENTREGABLES**: [ENTREGABLES.md](ENTREGABLES.md)
   - Checklist de lo que se ha completado
   - Lista de archivos entregables
   - Resumen de características
   - **Tiempo de lectura**: 5 minutos

---

## 🚀 Inicio Rápido (3 pasos)

```bash
# 1. Instalar dependencias
composer install

# 2. Crear base de datos
php setup-db.php

# 3. Iniciar servidor
php -S 127.0.0.1:8000 server.php
```

La API estará disponible en: `http://127.0.0.1:8000`

---

## 📦 Archivos Principales

### Código Fuente
```
app/
├── Models/
│   ├── User.php           ← Modelo de usuario
│   ├── Task.php           ← Modelo de tarea
│   └── Category.php       ← Modelo de categoría
├── Http/
│   └── Controllers/
│       ├── AuthController.php      ← Autenticación (registro, login)
│       ├── TaskController.php      ← CRUD de tareas
│       └── CategoryController.php  ← CRUD de categorías
```

### Rutas
```
routes/
└── api.php               ← Todas las rutas de la API
```

### Base de Datos
```
database/
└── migrations/
    ├── 2024_05_08_120000_create_categories_table.php
    └── 2024_05_08_120001_create_tasks_table.php
```

### Documentación
```
README.md                  ← Documentación principal
API_DOCUMENTATION.md       ← Documentación técnica
QUICKSTART.md             ← Guía rápida
CURL_EXAMPLES.md          ← Ejemplos con curl
POSTMAN_SETUP.md          ← Configuración de Postman
ENTREGABLES.md            ← Resumen de entregables
```

### Utilitarios
```
setup-db.php              ← Script para crear BD
setup-database.sql        ← SQL para crear tablas
server.php                ← Router para servidor PHP
serve.php                 ← Script para iniciar servidor
Postman_Collection.json   ← Colección lista para importar
```

---

## 🔗 Endpoints Principales

### Autenticación (Públicos)
```
POST   /api/register      ← Registrar usuario
POST   /api/login         ← Iniciar sesión (obtener token)
```

### Protegidos (Requieren Token)
```
POST   /api/logout                    ← Cerrar sesión
GET    /api/user                      ← Obtener usuario actual

GET    /api/tasks                     ← Listar tareas (con filtros)
POST   /api/tasks                     ← Crear tarea
GET    /api/tasks/{id}               ← Ver tarea
PUT    /api/tasks/{id}               ← Actualizar tarea
DELETE /api/tasks/{id}               ← Eliminar tarea

GET    /api/categories               ← Listar categorías
POST   /api/categories               ← Crear categoría
GET    /api/categories/{id}          ← Ver categoría
PUT    /api/categories/{id}          ← Actualizar categoría
DELETE /api/categories/{id}          ← Eliminar categoría
```

---

## ✨ Características Principales

### ✅ Nivel 1 - APROBADO (5-6)
- API funcional con Laravel
- Autenticación por token (Sanctum)
- CRUD completo de tareas
- Control de acceso (cada usuario solo ve sus tareas)
- Validaciones de datos
- Respuestas en JSON

### ✅ Nivel 2 - NOTABLE (hasta 7)
- Tabla de categorías
- Relación entre tareas y categorías
- CRUD de categorías
- Filtrado por categoría

### ✅ Nivel 3 - EXCELENTE (hasta 10)
- Paginación: `?per_page=10&page=1`
- Filtrado: `?category_id=1`
- Ordenación: `?order_by=created_at&order=asc`
- Combinación de filtros

---

## 🔐 Seguridad Implementada

✅ Autenticación por token (Laravel Sanctum)
✅ Validación de datos en entrada
✅ Control de acceso por propietario
✅ Contraseñas hasheadas con bcrypt
✅ Respuestas JSON consistentes
✅ Manejo robusto de errores

---

## 🗄️ Base de Datos

### Tablas Creadas
- `users` - Usuarios registrados
- `tasks` - Tareas de los usuarios
- `categories` - Categorías para las tareas
- `personal_access_tokens` - Tokens de Sanctum

### Relaciones
```
users (1) ──→ (Many) tasks
tasks (Many) ──→ (1) categories
```

---

## 📊 Estructura del Flujo

```
1. Usuario se registra
   ↓
2. Usuario inicia sesión (obtiene token)
   ↓
3. Usuario crea categorías (opcional)
   ↓
4. Usuario crea tareas (con o sin categoría)
   ↓
5. Usuario puede:
   - Listar tareas (con filtros, paginación, ordenación)
   - Ver detalles de una tarea
   - Actualizar tarea
   - Eliminar tarea
   ↓
6. Usuario cierra sesión
```

---

## 🧪 Cómo Probar

### Opción A: Con Postman (Recomendado)
1. Leer [POSTMAN_SETUP.md](POSTMAN_SETUP.md)
2. Importar `Postman_Collection.json`
3. Seguir el flujo de prueba recomendado

### Opción B: Con cURL
1. Leer [CURL_EXAMPLES.md](CURL_EXAMPLES.md)
2. Copiar ejemplos y ejecutar en terminal

### Opción C: Con PHP
1. Usar el cliente HTTP de Laravel
2. Ver [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

---

## 🛠️ Stack Tecnológico

- **Framework**: Laravel 8.83.27
- **Autenticación**: Laravel Sanctum 2.11.0
- **Base de Datos**: MySQL
- **PHP**: 8.0+
- **HTTP Client**: Guzzle 7.x

---

## 📋 Checklist de Preparación

- [ ] PHP 8.0+ instalado
- [ ] MySQL/MariaDB instalado y ejecutándose
- [ ] Composer instalado
- [ ] Postman descargado (opcional pero recomendado)
- [ ] Dependencias instaladas (`composer install`)
- [ ] Base de datos creada (`php setup-db.php`)
- [ ] Servidor iniciado (`php -S 127.0.0.1:8000 server.php`)

---

## ❓ Preguntas Frecuentes

**P: ¿Cómo inicio el servidor?**
A: Ejecuta `php -S 127.0.0.1:8000 server.php` en el directorio del proyecto.

**P: ¿Dónde obtengo el token?**
A: Inicia sesión con POST `/api/login` - el token se devuelve en la respuesta.

**P: ¿Cómo incluyo el token en las solicitudes?**
A: Añade el header: `Authorization: Bearer {TU_TOKEN_AQUI}`

**P: ¿Puedo ver las tareas de otros usuarios?**
A: No, cada usuario solo puede ver sus propias tareas (control de acceso implementado).

**P: ¿Cuántos endpoints hay?**
A: 14 endpoints en total (4 de autenticación, 5 de tareas, 5 de categorías).

**P: ¿Necesito Postman para probar?**
A: No, puedes usar cURL, Insomnia, o cualquier cliente HTTP. Pero Postman hace más fácil.

---

## 📞 Soporte de Documentación

Para cada aspecto del proyecto, consulta:

| Aspecto | Documento |
|---------|-----------|
| Instalación | [QUICKSTART.md](QUICKSTART.md) |
| Postman | [POSTMAN_SETUP.md](POSTMAN_SETUP.md) |
| Endpoints | [README.md](README.md) |
| Ejemplos prácticos | [CURL_EXAMPLES.md](CURL_EXAMPLES.md) |
| Detalles técnicos | [API_DOCUMENTATION.md](API_DOCUMENTATION.md) |
| Entregables | [ENTREGABLES.md](ENTREGABLES.md) |

---

## 🎓 Objetivos de Aprendizaje

Con este proyecto aprendes:
✅ Desarrollo de APIs REST
✅ Autenticación por token
✅ Seguridad en aplicaciones web
✅ Patrón Modelo-Vista-Controlador (MVC)
✅ Base de datos relacional
✅ Validaciones de datos
✅ Manejo de errores
✅ Testing de APIs

---

## 📝 Notas Importantes

1. **Base de Datos**: Se crea automáticamente con `php setup-db.php`
2. **Tokens**: Expiran según la configuración en `config/sanctum.php`
3. **Validaciones**: Todas las entradas se validan antes de procesar
4. **Contraseñas**: Se hashean con bcrypt antes de almacenarse
5. **Control de Acceso**: Implementado a nivel de controlador

---

## 🎉 ¡Listo para Empezar!

1. Lee [QUICKSTART.md](QUICKSTART.md) (5 minutos)
2. Instala las dependencias (2 minutos)
3. Crea la base de datos (1 minuto)
4. Inicia el servidor (1 minuto)
5. Importa la colección en Postman (2 minutos)
6. ¡Comienza a probar! 🚀

---

**Versión**: 1.0
**Fecha**: Mayo 8, 2026
**Estado**: Completado y listo para usar

---

## 📚 Orden Recomendado de Lectura

```
1. Este archivo (ÍNDICE) ← Estás aquí
   ↓
2. QUICKSTART.md (5 min)
   ↓
3. POSTMAN_SETUP.md (10 min)
   ↓
4. README.md (15 min)
   ↓
5. CURL_EXAMPLES.md (10 min)
   ↓
6. API_DOCUMENTATION.md (20 min)
   ↓
7. ENTREGABLES.md (5 min)
   ↓
¡A probar la API! 🚀
```

Tiempo total estimado: **75 minutos** para entender completamente el proyecto.

---

Para cualquier duda o problema, consulta la sección de "Solución de Problemas" en [QUICKSTART.md](QUICKSTART.md).

¡Disfruta del proyecto! 🎊
