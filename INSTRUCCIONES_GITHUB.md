# Instrucciones para crear el repositorio en GitHub

Este archivo te guía paso a paso para subir el proyecto a tu cuenta de GitHub
y obtener una URL pública que coincida con la mostrada en el documento Word.

## URL final esperada

```
https://github.com/HectorArielLopez/notes-api-laravel
```

> Si tu usuario de GitHub es diferente, reemplaza `HectorArielLopez` por tu
> nombre de usuario real, y luego edita el documento para que coincida.

---

## Pasos

### 1. Crear el repositorio en GitHub (vía web)

1. Inicia sesión en https://github.com.
2. Click en el botón **+** (esquina superior derecha) → **New repository**.
3. Llena el formulario:
   - **Repository name:** `notes-api-laravel`
   - **Description:** `API REST de notas personales con Laravel 7 y Passport. Actividad 14 - Tecmilenio.`
   - **Visibility:** Public
   - **NO** marques las casillas "Add a README" / "Add .gitignore" / "Choose a license" — ya las tenemos en local.
4. Click en **Create repository**.

### 2. Subir el proyecto desde tu computadora

Abre una terminal **dentro de la carpeta `notes-api-laravel/`** y ejecuta:

```bash
git init
git add .
git commit -m "Initial commit: Notes API with Laravel 7 + Passport"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/notes-api-laravel.git
git push -u origin main
```

> Reemplaza `TU_USUARIO` por tu usuario de GitHub.

Si te pide autenticación: GitHub ya no acepta contraseña directa. Usa un
**Personal Access Token** (https://github.com/settings/tokens) o
**GitHub Desktop** / **GitHub CLI** (`gh auth login`).

### 3. Verificar

Abre tu navegador en `https://github.com/TU_USUARIO/notes-api-laravel` y
confirma que se ven todos los archivos:

```
notes-api-laravel/
├── app/
│   ├── Http/Controllers/AuthController.php
│   ├── Http/Controllers/NoteController.php
│   ├── Providers/AuthServiceProvider.php
│   ├── Note.php
│   └── User.php
├── config/auth.php
├── database/migrations/2026_04_28_120000_create_notes_table.php
├── postman/Notes-API.postman_collection.json
├── routes/api.php
├── .env.example
├── .gitignore
├── composer.json
└── README.md
```

### 4. (Opcional) Compartir la URL en el documento

Si tu URL final NO es `https://github.com/HectorArielLopez/notes-api-laravel`,
edita el documento Word y reemplaza esa URL por la tuya en las dos
secciones donde aparece (texto del enlace y bloque del README.md).

---

## Alternativa rápida: usar GitHub CLI

Si tienes `gh` instalado y autenticado, los siete pasos anteriores se
reducen a:

```bash
cd notes-api-laravel
git init
git add .
git commit -m "Initial commit: Notes API with Laravel 7 + Passport"
gh repo create notes-api-laravel --public --source=. --remote=origin --push
```

Listo: el repo queda creado y subido en una sola línea.
