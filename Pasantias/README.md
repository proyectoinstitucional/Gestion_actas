# Gestión de Actas — IPET N°363

Sistema web para la digitalización y gestión de actas de exámenes y coloquios del IPET N°363.

**Estado:** Versión de prácticas (sin subida de escaneos).  
**Lenguajes / Tecnologías:** PHP 8.x, MySQL / MariaDB, HTML, CSS (Bootstrap 5), JS (AJAX).

---

## Contenido del repositorio

- `public/` — Código público (módulos: actas, alumnos, profesores, materias, ajax).
- `config/db_connect.php` — Conexión a la base de datos.
- `sql/database.sql` — Script para crear la base de datos y tablas (dump).
- `MANUAL_DE_INICIO.md` — Guía de instalación desde 0.
- `requirements.txt` — Requisitos mínimos del sistema.

---

## Requisitos

Ver `requirements.txt`. Resumen:
- PHP >= 8.0 (recomendado 8.2)
- MySQL >= 5.7 o MariaDB >= 10.4
- Apache (XAMPP recomendado en Windows)
- git
- phpMyAdmin (opcional pero recomendable)

---

## Instalación rápida (resumen)

1. Instalar XAMPP o LAMP.
2. Copiar la carpeta `gestion_actas` a la carpeta pública del servidor (ej. `C:\xampp\htdocs\gestion_actas` o `/var/www/html/gestion_actas`).
3. Crear la base de datos e importar `sql/database.sql`.
4. Editar `config/db_connect.php` con credenciales (host, user, pass, dbname).
5. Abrir `http://localhost/gestion_actas/public/` en el navegador.

Guía completa en `MANUAL_DE_INICIO.md`.

---

## Endpoints principales (resumen)

Módulo Alumnos:
- `/public/alumnos/indexalumnos.php`
- `/public/alumnos/listaralumnos.php`
- `/public/alumnos/detallealumnos.php`
- `/public/alumnos/formalumnos.php`
- `/public/alumnos/autocomplete_alumnos.php`

Módulo Profesores:
- `/public/profesores/indexprofesores.php`
- `/public/profesores/agregarprofesores.php`
- `/public/profesores/listaprofesores.php`
- `/public/profesores/editarprofesores.php`
- `/public/profesores/relacion_materia.php`
- `/public/ajax/buscar_profesores.php` *(filtra profesores por materia)*

Módulo Materias:
- `/public/materias/indexmaterias.php`
- `/public/materias/agregarmaterias.php`
- `/public/materias/editarmaterias.php`
- `/public/materias/listarmaterias.php`

Módulo Actas:
- `/public/actas/indexactas.php`
- `/public/actas/listaactas.php`
- `/public/actas/detalleactas.php`
- `/public/actas/formactas.php`
- `/public/actas/procesar_acta.php`
- `/public/actas/anular_acta.php`

AJAX y utilidades:
- `/public/ajax/buscar_profesores.php`
- `/public/ajax/autocomplete_materias.php`
- `/public/ajax/autocomplete_profesores.php`
- `/public/ajax/validar_dni.php`

---

## Notas importantes

- En esta versión **no se permite subir archivos escaneados**. El campo `archivo_scan` fue eliminado de la BD.
- Evitar nombres de archivo con caracteres no-ASCII (por ejemplo `ñ`) para máxima compatibilidad con servidores Linux.
- Asegurar permisos de escritura en carpetas necesarias si se agrega subida en futuras versiones.


