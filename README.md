# Capturas de Pruebas en Postman

Este documento recoge las capturas realizadas en Postman durante la validacion de la API REST. Cada imagen muestra una peticion JSON o una respuesta correcta del servidor.

## Resumen de capturas

| Captura | Archivo | Proposito |
|---|---|---|
| 1 | [image.png](image.png) | Registro de usuario con respuesta `201 Created` y token devuelto |
| 2 | [image copy.png](image%20copy.png) | Inicio de sesion con respuesta `200 OK` y token de acceso |
| 3 | [image copy 2.png](image%20copy%202.png) | Consulta del usuario autenticado con `Authorization: Bearer ...` |
| 4 | [image copy 3.png](image%20copy%203.png) | Cierre de sesion con respuesta `200 OK` |
| 5 | [image copy 4.png](image%20copy%204.png) | Creacion de categoria con respuesta `201 Created` |
| 6 | [image copy 5.png](image%20copy%205.png) | Creacion de tarea con respuesta `201 Created` |

## Detalle de las capturas

### 1. Registro de usuario
![Registro de usuario](image.png)

La primera captura muestra la peticion `POST /api/register` en Postman. Se envia JSON con `name`, `email` y `password`, y la API responde con `201 Created`.

Respuesta observada:
- `success: true`
- `message: User registered successfully`
- `data.user` con los datos del usuario creado
- `data.token` con el token de acceso

### 2. Inicio de sesion
![Inicio de sesion](image%20copy.png)

La segunda captura muestra la peticion `POST /api/login`. Se envia el email y la contraseña del usuario creado anteriormente.

Respuesta observada:
- `success: true`
- `message: Login successful`
- `data.user` con la informacion del usuario
- `data.token` con el token para acceder a rutas protegidas

### 3. Obtener usuario autenticado
![Usuario autenticado](image%20copy%202.png)

La tercera captura muestra la peticion `GET /api/user` usando el header `Authorization: Bearer ...`.

Respuesta observada:
- `success: true`
- `data` con el usuario autenticado
- Se confirma que el token funciona correctamente

### 4. Cierre de sesion
![Logout](image%20copy%203.png)

La cuarta captura muestra la peticion `POST /api/logout` con autenticacion por token.

Respuesta observada:
- `success: true`
- `message: Logout successful`

### 5. Creacion de categoria
![Crear categoria](image%20copy%204.png)

La quinta captura muestra la peticion `POST /api/categories` con JSON en el body y headers de autenticacion.

Respuesta observada:
- `success: true`
- `message: Category created successfully`
- `data` con `name`, `description`, `created_at`, `updated_at` e `id`

### 6. Creacion de tarea
![Crear tarea](image%20copy%205.png)

La sexta captura muestra la peticion `POST /api/tasks` con JSON en el body y autenticacion por token.

Respuesta observada:
- `success: true`
- `message: Task created successfully`
- `data` con `name`, `comment`, `category_id`, `user_id`, `created_at`, `updated_at` e `id`

## Conclusiones

Estas capturas demuestran el flujo principal de la API:

1. Registro de usuario
2. Inicio de sesion y obtencion del token
3. Acceso a una ruta protegida
4. Cierre de sesion
5. Creacion de categoria
6. Creacion de tarea

Con esto queda verificado el funcionamiento basico de autenticacion, uso de JSON y CRUD principal de la API.
