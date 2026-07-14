<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'GOLERO | Copa del Mundo 2026' ?></title>
    <meta name="description" content="GOLERO - Sistema web informativo del Mundial de Fútbol 2026. Estadísticas, resultados, equipos y más.">
    
    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Google Fonts: Anton + Inter + JetBrains Mono -->
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- GSAP + ScrollTrigger + ScrollSmoother from CDN -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollSmoother.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    
    <!-- Swiper.js -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/animations.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/responsive.css">
    
    <!-- Favicon SVG -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚽</text></svg>">
</head>
<body>
    <!-- Page Loader -->
    <div class="loader-screen" id="pageLoader">
        <div class="loader-icon">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="48" stroke="#FFC93C" stroke-width="2"/>
                <path d="M50 2 C62 18, 80 20, 90 30 L72 42 L50 30 Z" fill="rgba(255,201,60,0.15)" stroke="#FFC93C" stroke-width="1.5"/>
                <path d="M90 30 C98 45, 96 65, 82 80 L65 65 L72 42 Z" fill="rgba(255,201,60,0.1)" stroke="#FFC93C" stroke-width="1.5"/>
                <path d="M82 80 C68 92, 45 95, 28 85 L35 65 L65 65 Z" fill="rgba(255,201,60,0.15)" stroke="#FFC93C" stroke-width="1.5"/>
                <path d="M28 85 C12 72, 5 50, 10 32 L30 40 L35 65 Z" fill="rgba(255,201,60,0.1)" stroke="#FFC93C" stroke-width="1.5"/>
                <path d="M10 32 C18 15, 35 5, 50 2 L50 30 L30 40 Z" fill="rgba(255,201,60,0.15)" stroke="#FFC93C" stroke-width="1.5"/>
                <circle cx="50" cy="50" r="14" stroke="#FFC93C" stroke-width="1.5" fill="rgba(255,201,60,0.05)"/>
                <line x1="50" y1="2" x2="50" y2="36" stroke="#FFC93C" stroke-width="1" opacity="0.4"/>
                <line x1="90" y1="30" x2="64" y2="44" stroke="#FFC93C" stroke-width="1" opacity="0.4"/>
                <line x1="82" y1="80" x2="60" y2="62" stroke="#FFC93C" stroke-width="1" opacity="0.4"/>
                <line x1="28" y1="85" x2="40" y2="62" stroke="#FFC93C" stroke-width="1" opacity="0.4"/>
                <line x1="10" y1="32" x2="36" y2="44" stroke="#FFC93C" stroke-width="1" opacity="0.4"/>
            </svg>
        </div>
        <div class="loader-title">COPA MUNDIAL</div>
        <div class="loader-subtitle">FIFA World Cup 26</div>
        <div class="loader-progress">
            <div class="loader-progress-bar" style="width:0%"></div>
        </div>
    </div>

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>
    
    <!-- Custom Cursor (desktop only) -->
    <div class="cursor-ring" id="cursorRing"></div>
    <div class="cursor-dot" id="cursorDot"></div>
    
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="<?= BASE_URL ?>/" class="nav-logo">
                GOLER<span class="logo-accent">⚽</span>
            </a>
            
            <div class="nav-links" id="navLinks">
                <a href="<?= BASE_URL ?>/#partidos" class="nav-link">
                    <i data-lucide="calendar" class="nav-icon"></i>
                    <span>Partidos</span>
                </a>
                <a href="<?= BASE_URL ?>/#grupos" class="nav-link">
                    <i data-lucide="shield" class="nav-icon"></i>
                    <span>Grupos</span>
                </a>
                <a href="<?= BASE_URL ?>/equipos" class="nav-link">
                    <i data-lucide="users" class="nav-icon"></i>
                    <span>Equipos</span>
                </a>
                <a href="<?= BASE_URL ?>/estadisticas" class="nav-link">
                    <i data-lucide="bar-chart-2" class="nav-icon"></i>
                    <span>Estadísticas</span>
                </a>
                <a href="<?= BASE_URL ?>/noticias" class="nav-link">
                    <i data-lucide="newspaper" class="nav-icon"></i>
                    <span>Noticias</span>
                </a>
            </div>
            
            <div class="nav-actions">
                <span class="live-badge">
                    <span class="live-dot"></span>
                    EN VIVO
                </span>
                <a href="<?= BASE_URL ?>/auth/login" class="btn btn-gold btn-sm">
                    Admin Panel
                </a>
            </div>
            
            <button class="nav-toggle" id="navToggle" aria-label="Menú">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>
    
    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-content">
            <a href="<?= BASE_URL ?>/#partidos" class="mobile-link">Partidos</a>
            <a href="<?= BASE_URL ?>/#grupos" class="mobile-link">Grupos</a>
            <a href="<?= BASE_URL ?>/equipos" class="mobile-link">Equipos</a>
            <a href="<?= BASE_URL ?>/estadisticas" class="mobile-link">Estadísticas</a>
            <a href="<?= BASE_URL ?>/noticias" class="mobile-link">Noticias</a>
            <a href="<?= BASE_URL ?>/auth/login" class="mobile-link">Admin Panel</a>
        </div>
    </div>

    <main class="main-content">
