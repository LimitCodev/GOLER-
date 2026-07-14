<?php
/**
 * Configuración principal del sistema GOLERO
 * Mundial de Fútbol 2026
 */

// Modo debug (cambiar a false en producción)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Rutas base
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// URL base — auto-detección para local y hosting
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
    define('BASE_URL', '');  // Local: php -S desde /public
} else {
    define('BASE_URL', '');  // Hosting: public/ es la raíz del dominio
}

// Base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'mundial2026_golero');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Paginación
define('ITEMS_PER_PAGE', 12);

// Configuración de sesión
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
    if (empty($_SESSION['created_at'])) {
        $_SESSION['created_at'] = time();
    } elseif (time() - $_SESSION['created_at'] > 3600) {
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['created_at'] = time();
    }
}

// Funciones de utilidad
function redirect($url) {
    header('Location: ' . BASE_URL . $url);
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function isActive($current, $page) {
    return $current === $page ? 'active' : '';
}

function formatNumber($num) {
    return number_format($num, 0, ',', '.');
}

function timeAgo($datetime) {
    $now = new DateTime();
    $past = new DateTime($datetime);
    $diff = $now->diff($past);
    
    if ($diff->y > 0) return $diff->y . ' año' . ($diff->y > 1 ? 's' : '');
    if ($diff->m > 0) return $diff->m . ' mes' . ($diff->m > 1 ? 'es' : '');
    if ($diff->d > 0) return $diff->d . ' día' . ($diff->d > 1 ? 's' : '');
    if ($diff->h > 0) return $diff->h . ' hora' . ($diff->h > 1 ? 's' : '');
    if ($diff->i > 0) return $diff->i . ' min';
    return 'Ahora';
}

function get_flag(string $pais): string {
    $flags = [
        'Mexico' => "\xF0\x9F\x87\xB2\xF0\x9F\x87\xBD",
        'Sudafrica' => "\xF0\x9F\x87\xBF\xF0\x9F\x87\xA6",
        'Corea del Sur' => "\xF0\x9F\x87\xB0\xF0\x9F\x87\xB7",
        'Chequia' => "\xF0\x9F\x87\xA8\xF0\x9F\x87\xFF",
        'Suiza' => "\xF0\x9F\x87\xA8\xF0\x9F\x87\xAD",
        'Canada' => "\xF0\x9F\x87\xA8\xF0\x9F\x87\xA6",
        'Bosnia y Herzegovina' => "\xF0\x9F\x87\xA7\xF0\x9F\x87\xA6",
        'Catar' => "\xF0\x9F\x87\xB6\xF0\x9F\x87\xA6",
        'Brasil' => "\xF0\x9F\x87\xA7\xF0\x9F\x87\xB7",
        'Marruecos' => "\xF0\x9F\x87\xB2\xF0\x9F\x87\xA6",
        'Escocia' => "\u{1F3F4}\u{E0067}\u{E0062}\u{E0073}\u{E0063}\u{E0074}\u{E007F}",
        'Haiti' => "\xF0\x9F\x87\xAD\xF0\x9F\x87\xB9",
        'Estados Unidos' => "\xF0\x9F\x87\xBA\xF0\x9F\x87\xB8",
        'Australia' => "\xF0\x9F\x87\xA6\xF0\x9F\x87\xBA",
        'Paraguay' => "\xF0\x9F\x87\xB5\xF0\x9F\x87\xBE",
        'Turquia' => "\xF0\x9F\x87\xB9\xF0\x9F\x87\xB7",
        'Alemania' => "\xF0\x9F\x87\xA9\xF0\x9F\x87\xAA",
        'Costa de Marfil' => "\xF0\x9F\x87\xA8\xF0\x9F\x87\xAE",
        'Ecuador' => "\xF0\x9F\x87\xAA\xF0\x9F\x87\xA8",
        'Curazao' => "\xF0\x9F\x87\xA8\xF0\x9F\x87\xBE",
        'Paises Bajos' => "\xF0\x9F\x87\xB3\xF0\x9F\x87\xB1",
        'Japon' => "\xF0\x9F\x87\xAF\xF0\x9F\x87\xB5",
        'Suecia' => "\xF0\x9F\x87\xB8\xF0\x9F\x87\xAA",
        'Tunez' => "\xF0\x9F\x87\xB9\xF0\x9F\x87\xBF",
        'Belgica' => "\xF0\x9F\x87\xA7\xF0\x9F\x87\xAA",
        'Egipto' => "\xF0\x9F\x87\xAA\xF0\x9F\x87\xAC",
        'Iran' => "\xF0\x9F\x87\xAE\xF0\x9F\x87\xB7",
        'Nueva Zelanda' => "\xF0\x9F\x87\xB3\xF0\x9F\x87\xBF",
        'Espana' => "\xF0\x9F\x87\xAA\xF0\x9F\x87\xB8",
        'Cabo Verde' => "\xF0\x9F\x87\xA8\xF0\x9F\x87\xBB",
        'Uruguay' => "\xF0\x9F\x87\xBA\xF0\x9F\x87\xBE",
        'Arabia Saudita' => "\xF0\x9F\x87\xB8\xF0\x9F\x87\xA6",
        'Francia' => "\xF0\x9F\x87\xAB\xF0\x9F\x87\xB7",
        'Noruega' => "\xF0\x9F\x87\xB3\xF0\x9F\x87\xB4",
        'Senegal' => "\xF0\x9F\x87\xB8\xF0\x9F\x87\xB3",
        'Irak' => "\xF0\x9F\x87\xAE\xF0\x9F\x87\xA9",
        'Argentina' => "\xF0\x9F\x87\xA6\xF0\x9F\x87\xB7",
        'Austria' => "\xF0\x9F\x87\xA6\xF0\x9F\x87\xB9",
        'Argelia' => "\xF0\x9F\x87\xA9\xF0\x9F\x87\xBF",
        'Jordania' => "\xF0\x9F\x87\xAF\xF0\x9F\x87\xB4",
        'Colombia' => "\xF0\x9F\x87\xA8\xF0\x9F\x87\xB4",
        'Portugal' => "\xF0\x9F\x87\xB5\xF0\x9F\x87\xB9",
        'RD Congo' => "\xF0\x9F\x87\xA9\xF0\x9F\x87\xAC",
        'Uzbekistan' => "\xF0\x9F\x87\xBA\xF0\x9F\x87\xBF",
        'Inglaterra' => "\u{1F3F4}\u{E0067}\u{E0062}\u{E0065}\u{E006E}\u{E0067}\u{E007F}",
        'Croacia' => "\xF0\x9F\x87\xAD\xF0\x9F\x87\xB7",
        'Ghana' => "\xF0\x9F\x87\xAC\xF0\x9F\x87\xAD",
        'Panama' => "\xF0\x9F\x87\xB5\xF0\x9F\x87\xA6",
    ];
    return $flags[$pais] ?? '🏳️';
}
