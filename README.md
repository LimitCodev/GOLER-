# GOLERO

Sistema web del Mundial de Fútbol 2026 hecho en PHP con arquitectura MVC y MySQL.

**EN —** A web app for the 2026 FIFA World Cup, built with plain PHP (MVC) and MySQL. It shows matches, teams, players, stats and news, and has an admin panel.

## Funciones principales

- Sitio público con partidos, equipos, jugadores, estadísticas y noticias, cada uno con su página de detalle.
- Gráficas en la portada con Chart.js y animaciones al hacer scroll con GSAP.
- Login con sesiones, contraseñas con `password_hash` y protección CSRF en los formularios.
- Panel de administración para crear y editar partidos, equipos, jugadores, noticias y usuarios, registrar goles y añadir multimedia por URL.
- Triggers en MySQL que actualizan el marcador y las estadísticas al registrar goles y tarjetas.

## Stack

- Backend: PHP 8 sin framework, PDO, router propio.
- Base de datos: MySQL o MariaDB (`database/mundial2026.sql`).
- Frontend: HTML, CSS y JavaScript vanilla. GSAP, Chart.js, Swiper y Lucide se cargan por CDN.

## Cómo ejecutarlo en local

Necesitas PHP 8 con las extensiones PDO, PDO_MySQL y mbstring, y un servidor MySQL.

1. Crea el esquema y carga los datos. `mundial2026.sql` borra y vuelve a crear la base `mundial2026_golero`.

   ```bash
   mysql -u root -p < database/mundial2026.sql
   mysql -u root -p < database/insert_data.sql
   ```

2. Revisa las credenciales `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS` en `config/config.php`.
3. Levanta el servidor desde la carpeta `public`:

   ```bash
   cd public
   php -S localhost:8000
   ```

4. Abre `http://localhost:8000`. El panel está en `/admin`.

Para Apache (XAMPP, Laragon) o un hosting, sigue `INSTALL.md`. Ahí también están los usuarios de demostración.

## Estructura

```
app/
  controllers/   controladores (público y admin)
  core/          Router, Controller base y conexión PDO
  models/        un modelo por tabla
  views/         vistas PHP del sitio y del panel
config/          configuración y funciones de ayuda
database/        esquema, triggers y datos de ejemplo
public/          index.php (front controller), .htaccess y assets
```

## Contexto

Proyecto académico de 2026. Licencia MIT.
