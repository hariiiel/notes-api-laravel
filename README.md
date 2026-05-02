# Notes API — Laravel 7 + Passport

[![Laravel](https://img.shields.io/badge/Laravel-7.x-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat&logo=php)](https://www.php.net)
[![Passport](https://img.shields.io/badge/Auth-Laravel%20Passport-006C36?style=flat)](https://laravel.com/docs/7.x/passport)
[![License](https://img.shields.io/badge/License-Academic-blue?style=flat)]()

API REST para la gestión de notas personales, desarrollada como entrega de la **Actividad 14** del curso de **Diseño de Aplicaciones Web**, Universidad Tecmilenio Campus Villahermosa. La API expone operaciones CRUD completas sobre el recurso `note` y autenticación basada en tokens OAuth 2.0 mediante **Laravel Passport**.

---

## Tabla de contenidos

- [Equipo de desarrollo](#equipo-de-desarrollo)
- [Stack tecnológico](#stack-tecnológico)
- [Requisitos del entorno](#requisitos-del-entorno)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Endpoints disponibles](#endpoints-disponibles)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Pruebas con Postman](#pruebas-con-postman)
- [Códigos de estado HTTP](#códigos-de-estado-http)
- [Modelo de datos](#modelo-de-datos)
- [Troubleshooting](#troubleshooting)
- [Licencia](#licencia)

---

## Equipo de desarrollo

| Integrante | Rol principal |
|---|---|
| Héctor Ariel López Ramos | Backend / Passport / Documentación |
| José Guadalupe Luna | Modelado de datos / Migraciones |
| Carlos Alberto Pérez Burelo | Pruebas Postman / README |

**Docente:** José Ricardo Zapata Solis
**Asignatura:** Diseño de Aplicaciones Web — Topic 14: Laravel & Vue

---

## Stack tecnológico

- **Framework:** Laravel 7.30
- **Lenguaje:** PHP 7.4
- **ORM:** Eloquent
- **Autenticación:** Laravel Passport 9.x (OAuth 2.0)
- **Base de datos:** MySQL 8.0
- **Servidor web local:** Laragon / Apache
- **Cliente de pruebas:** Postman 10.x

---

## Requisitos del entorno

- PHP `>= 7.4`
- Composer `>= 2.x`
- MySQL `>= 8.0`
- Extensiones PHP: `bcmath`, `ctype`, `json`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`

---

## Instalación

```bash
# 1) Clonar el repositorio
git clone https://github.com/HectorArielLopez/notes-api-laravel.git
cd notes-api-laravel

# 2) Instalar dependencias
composer install

# 3) Generar archivo de entorno y clave de aplicación
cp .env.example .env
php artisan key:generate

# 4) Crear la base de datos MySQL llamada `laravel_api`
#    y ajustar credenciales en .env

# 5) Ejecutar migraciones
php artisan migrate

# 6) Generar llaves y clientes OAuth de Passport
php artisan passport:install

# 7) Levantar el servidor de desarrollo
php artisan serve
```

La API quedará disponible en `http://127.0.0.1:8000/api`.

---

## Configuración

### Variables del archivo `.env`

```env
APP_NAME="Notes API"
APP_ENV=local
APP_KEY=base64:GENERADA_POR_ARTISAN
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_api
DB_USERNAME=root
DB_PASSWORD=

APP_TIMEZONE=America/Mexico_City
```

---

## Endpoints disponibles

### Autenticación

| Método | Ruta                | Auth | Descripción                              |
|--------|---------------------|------|------------------------------------------|
| POST   | `/api/auth/signup`  | No   | Registrar un nuevo usuario               |
| POST   | `/api/auth/login`   | No   | Iniciar sesión y obtener token Bearer    |
| GET    | `/api/auth/user`    | Sí   | Obtener datos del usuario autenticado    |
| GET    | `/api/auth/logout`  | Sí   | Cerrar sesión (revoca el token)          |

### Recurso `notes` (CRUD público)

| Método | Ruta                | Auth | Descripción                          |
|--------|---------------------|------|--------------------------------------|
| GET    | `/api/notes`        | No   | Listar todas las notas               |
| POST   | `/api/notes`        | No   | Crear una nueva nota                 |
| GET    | `/api/notes/{id}`   | No   | Consultar una nota específica        |
| PUT    | `/api/notes/{id}`   | No   | Editar una nota existente            |
| DELETE | `/api/notes/{id}`   | No   | Eliminar una nota                    |

> Conforme al enunciado de la actividad, las notas pueden ser editadas por cualquier usuario, por lo cual el recurso `notes` no aplica el middleware `auth:api`.

### Ejemplo de petición

```bash
# Login
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"hector.lopez@tecmilenio.mx","password":"Tecm2026!"}'

# Crear una nota
curl -X POST http://127.0.0.1:8000/api/notes \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Reunión de equipo",
    "author": "Héctor Ariel López Ramos",
    "body": "Revisión semanal del avance de la API.",
    "classification": "trabajo"
  }'
```

---

## Estructura del proyecto

```
notes-api-laravel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php       ← Registro / Login / Logout / User
│   │       └── NoteController.php       ← CRUD de notas
│   ├── Providers/
│   │   └── AuthServiceProvider.php      ← Passport::routes()
│   ├── Note.php                          ← Modelo Eloquent
│   └── User.php                          ← Modelo con HasApiTokens
├── config/
│   └── auth.php                          ← guard 'api' = passport
├── database/
│   └── migrations/
│       └── 2026_04_28_120000_create_notes_table.php
├── routes/
│   └── api.php                           ← Definición de endpoints
├── postman/
│   └── Notes-API.postman_collection.json
├── .env.example
├── .gitignore
└── README.md
```

---

## Pruebas con Postman

En la carpeta `postman/` se incluye la colección `Notes-API.postman_collection.json` con las trece solicitudes preconfiguradas, agrupadas en cuatro carpetas: `Auth`, `Notes (CRUD)`, `Errors` y `Environment`.

Para importarla:

1. Abrir Postman.
2. Click en **Import** → seleccionar el archivo JSON.
3. Definir la variable de entorno `base_url = http://127.0.0.1:8000`.
4. Ejecutar `Login` para guardar automáticamente el `access_token`.

---

## Códigos de estado HTTP

| Código | Significado              | Cuándo se devuelve                                     |
|--------|--------------------------|--------------------------------------------------------|
| 200    | OK                       | Operación exitosa (read, update, delete, login)        |
| 201    | Created                  | Recurso creado correctamente (signup, store)           |
| 401    | Unauthorized             | Token ausente, inválido o revocado                     |
| 404    | Not Found                | Recurso solicitado no existe                           |
| 422    | Unprocessable Entity     | Validación fallida en los datos de entrada             |
| 500    | Internal Server Error    | Error inesperado en el servidor                        |

---

## Modelo de datos

```sql
notes
├── id              BIGINT       PK, auto-increment
├── user_id         BIGINT NULL  FK → users.id (ON DELETE SET NULL)
├── title           VARCHAR(150) NOT NULL
├── author          VARCHAR(150) NOT NULL
├── body            TEXT         NOT NULL
├── classification  ENUM         ('personal','trabajo','escuela','familia','otros')
├── note_date       DATETIME     DEFAULT CURRENT_TIMESTAMP
├── created_at      TIMESTAMP
└── updated_at      TIMESTAMP
```

---

## Troubleshooting

| Problema | Solución |
|---|---|
| `personal access client not found` | Ejecutar `php artisan passport:install` |
| `SQLSTATE[42000] Syntax error` en migrate | Verificar que MySQL sea 5.7+ y que `DB_DATABASE` exista |
| `419 Page Expired` | Es API: enviar header `X-Requested-With: XMLHttpRequest` |
| Token expira muy rápido | Ajustar en `AuthServiceProvider`: `Passport::tokensExpireIn(now()->addDays(15))` |

---

## Licencia

Proyecto académico desarrollado con fines educativos.
© 2026 Universidad Tecmilenio — Campus Villahermosa.
