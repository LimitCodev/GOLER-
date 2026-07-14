# GOLERO — Guía de Instalación

Sistema Web Mundial de Fútbol 2026  
Arquitectura MVC · PHP 8.2 · MySQL 8.0

---

## Requisitos

- PHP 8.0 o superior (con extensiones: PDO, PDO_MySQL, mbstring)
- MySQL 5.7+ o MariaDB 10.3+
- Servidor web con soporte `.htaccess` (Apache) o equivalente
- Mod rewrite habilitado (Apache)

## Instalación Local (XAMPP / Laragon / MAMP)

### 1. Copiar el proyecto

Copia la carpeta `proyecto_mundial2026/` dentro de:
- **XAMPP**: `C:\xampp\htdocs\`
- **Laragon**: `C:\laragon\www\`
- **MAMP**: `/Applications/MAMP/htdocs/`

### 2. Crear la base de datos

1. Abre phpMyAdmin (`http://localhost/phpmyadmin`)
2. Haz clic en "Nueva base de datos"
3. Nombre: `mundial2026_golero`
4. Cotejamiento: `utf8mb4_general_ci`
5. Clic en "Crear"

### 3. Importar el script SQL

1. Selecciona la base de datos `mundial2026_golero`
2. Haz clic en la pestaña "Importar"
3. Selecciona el archivo `database/mundial2026.sql`
4. Clic en "Continuar" / "Go"

Esto creará las 20 tablas, triggers, procedimientos almacenados, funciones y datos de prueba.

### 4. Configurar credenciales

Edita el archivo `config/config.php` y ajusta las credenciales de la base de datos:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mundial2026_golero');
define('DB_USER', 'root');      // Tu usuario de MySQL
define('DB_PASS', '');           // Tu contraseña de MySQL
```

### 5. Configurar la URL base

En `config/config.php`, ajusta `BASE_URL` según tu entorno:

```php
// Local
define('BASE_URL', '/proyecto_mundial2026/public');

// Si copias directamente en la raíz de htdocs:
define('BASE_URL', '');
```

### 6. Acceder al sitio

- **Sitio público**: `http://localhost/proyecto_mundial2026/public/`
- **Panel administrativo**: `http://localhost/proyecto_mundial2026/public/admin`

### Usuarios de demostración

| Rol | Correo | Contraseña |
|-----|--------|-----------|
| Admin | admin@golero.com | admin123 |
| Editor | editor@golero.com | editor123 |

---

## Instalación en Hosting Gratuito

### Para InfinityFree / Byet.host / GoogieHost:

1. Sube todos los archivos vía el Administrador de Archivos del cPanel o vía FTP
2. La carpeta `public/` debe ser la raíz del dominio (o subdominio)
3. Crea la base de datos MySQL desde el panel de control
4. Importa `mundial2026.sql` desde phpMyAdmin
5. Edita `config/config.php` con las credenciales del hosting

### Estructura para hosting:

```
public_html/          ← raíz del dominio (equivalente a /public)
├── index.php
├── .htaccess
├── assets/
│   ├── css/
│   ├── js/
│   └── img/
└── uploads/

app/                  ← fuera del directorio público (por seguridad)
├── controllers/
├── models/
├── views/
└── core/

config/
└── config.php

database/
└── mundial2026.sql
```

**Importante**: Si tu hosting no permite archivos fuera de `public_html`, mueve `app/`, `config/` y `database/` dentro de `public_html` pero mantén la estructura. Ajusta las rutas en `config.php` si es necesario.

### Ajuste de rutas para hosting:

```php
// En config/config.php, si todo está en la raíz:
define('BASE_PATH', dirname(__DIR__));  // o la ruta correcta
define('BASE_URL', '');                 // vacío si es dominio principal
```

---

## Estructura del Proyecto

```
proyecto_mundial2026/
│
├── app/                          # Lógica de la aplicación
│   ├── controllers/              # Controladores MVC
│   │   ├── HomeController.php
│   │   ├── PartidoController.php
│   │   ├── EquipoController.php
│   │   ├── JugadorController.php
│   │   ├── EstadisticaController.php
│   │   ├── NoticiaController.php
│   │   ├── UsuarioController.php
│   │   └── AdminController.php
│   │
│   ├── models/                   # Modelos (acceso a BD)
│   │   ├── Pais.php
│   │   ├── Estadio.php
│   │   ├── Equipo.php
│   │   ├── Jugador.php
│   │   ├── Partido.php
│   │   ├── Gol.php
│   │   ├── Noticia.php
│   │   ├── Usuario.php
│   │   └── ... (20 modelos)
│   │
│   ├── views/                    # Vistas (HTML/PHP)
│   │   ├── layout/               # Header y footer públicos
│   │   ├── home/                 # Landing page
│   │   ├── partidos/             # Módulo de partidos
│   │   ├── equipos/              # Módulo de equipos
│   │   ├── jugadores/            # Módulo de jugadores
│   │   ├── estadisticas/         # Estadísticas
│   │   ├── noticias/             # Noticias
│   │   ├── auth/                 # Login
│   │   ├── admin/                # Panel administrativo
│   │   │   ├── layout/           # Sidebar admin
│   │   │   ├── index.php         # Dashboard
│   │   │   ├── partidos.php      # CRUD partidos
│   │   │   ├── equipos.php       # CRUD equipos
│   │   │   ├── jugadores.php     # CRUD jugadores
│   │   │   ├── gol.php           # Registrar goles
│   │   │   ├── noticias.php      # CRUD noticias
│   │   │   ├── multimedia.php    # CRUD multimedia
│   │   │   └── usuarios.php      # CRUD usuarios
│   │   └── errors/               # Páginas de error
│   │
│   └── core/                     # Componentes base del MVC
│       ├── Database.php          # Conexión PDO (Singleton)
│       ├── Controller.php        # Clase base controlador
│       └── Router.php            # Router de URLs
│
├── public/                       # Directorio público (web root)
│   ├── index.php                 # Front Controller
│   ├── .htaccess                 # Reglas de reescritura
│   └── assets/
│       ├── css/
│       │   ├── main.css          # Estilos principales (2500+ líneas)
│       │   ├── animations.css    # Animaciones CSS (1600+ líneas)
│       │   ├── responsive.css    # Responsive (3300+ líneas)
│       │   └── admin.css         # Estilos del admin (1700+ líneas)
│       ├── js/
│       │   ├── main.js           # JavaScript principal (1500+ líneas)
│       │   └── animations.js     # GSAP/ScrollTrigger (1200+ líneas)
│       └── img/                  # Imágenes estáticas
│
├── config/
│   └── config.php                # Configuración global
│
├── database/
│   └── mundial2026.sql           # Script SQL completo
│
└── INSTALL.md                    # Este archivo
```

---

## Base de Datos — 20+ Tablas

| # | Tabla | Descripción |
|---|-------|-------------|
| 1 | paises | Países participantes |
| 2 | estadios | Estadios del mundial |
| 3 | sedes | Ciudades sede |
| 4 | entrenadores | CT de cada equipo |
| 5 | equipos | Selecciones nacionales |
| 6 | jugadores | Jugadores de cada equipo |
| 7 | grupos | Grupos A–L |
| 8 | equipo_grupo | Relación equipo–grupo |
| 9 | fase_eliminatoria | Octavos, cuartos, semis, final |
| 10 | partidos | Calendario y resultados |
| 11 | goles | Goles por partido |
| 12 | tarjetas | Amarillas y rojas |
| 13 | arbitros | Árbitros del torneo |
| 14 | partido_arbitro | Relación partido–árbitro |
| 15 | estadisticas_jugador | Stats por jugador |
| 16 | estadisticas_equipo | Stats por equipo |
| 17 | multimedia | Imágenes y videos |
| 18 | noticias | Artículos del torneo |
| 19 | usuarios | Usuarios del sistema |
| 20 | roles | Roles (admin, editor, invitado) |
| 21 | comentarios | Comentarios en noticias |
| 22 | patrocinadores | Patrocinadores del torneo |

### Triggers

- **trg_after_gol_insert**: Al insertar un gol, actualiza el marcador del partido y las estadísticas del jugador automáticamente.
- **trg_after_tarjeta_insert**: Registra tarjetas en las estadísticas del jugador.
- **trg_after_partido_update**: Al finalizar un partido, actualiza las estadísticas del equipo (ganados/empatados/perdidos/puntos).

### Procedimiento Almacenado

- **sp_tabla_posiciones(grupo_id)**: Calcula la tabla de posiciones de un grupo específico.

### Función

- **fn_goleador_mundial()**: Retorna el nombre del goleador líder del torneo.

---

## Tecnologías Utilizadas

### Backend
- PHP 8.x con arquitectura MVC
- PDO con prepared statements (seguridad contra SQL injection)
- Sesiones PHP para autenticación
- password_hash / password_verify para contraseñas

### Frontend
- HTML5 semántico
- CSS3 (Custom Properties, Flexbox, Grid, animaciones @keyframes)
- JavaScript ES6+ (vanilla, sin frameworks)
- **GSAP 3.12** + ScrollTrigger — animaciones cinematográficas al scroll
- **Chart.js 4.4** — gráficas de estadísticas (barras, doughnut)
- **Swiper.js 11** — carruseles responsivos
- **Lucide Icons** — iconos vectoriales

### Librerías externas (CDN)
Todas las librerías se cargan vía CDN (no incluidas localmente), lo que:
- No增加了 el peso del proyecto
- No requiere npm o build tools
- Funciona en cualquier hosting PHP estándar

---

## Funcionalidades

### Sitio Público
- Landing cinematográfico con parallax y animaciones al scroll
- Partidos en vivo con marcador actual
- Tabla de posiciones por grupo (6 grupos)
- Ficha de equipos con plantilla de jugadores
- Estadísticas con gráficas interactivas
- Calendario de partidos con filtros
- Noticias del torneo
- Diseño 100% responsive (móvil, tablet, desktop)

### Panel Administrativo
- Dashboard con estadísticas generales
- CRUD de partidos (crear, editar, ver)
- CRUD de equipos
- CRUD de jugadores
- Registro de goles (activa triggers automáticos)
- CRUD de noticias
- Gestión de multimedia
- CRUD de usuarios con roles

---

## Solución de Problemas

**Error 500**: Verifica que PHP 8.x esté activo y que las extensiones PDO estén habilitadas.

**Páginas 404**: Asegúrate de que `mod_rewrite` esté habilitado en Apache y que el archivo `.htaccess` esté en `public/`.

**Estilos no cargan**: Verifica que `BASE_URL` en `config.php` apunte correctamente a la carpeta `public`.

**Base de datos**: Confirma que el nombre de la base de datos en `config.php` coincide con la que creaste.

---

GOLERO © 2026 — Proyecto Académico
