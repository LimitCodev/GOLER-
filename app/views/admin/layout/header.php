<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Admin | GOLERO' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚽</text></svg>">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <a href="<?= BASE_URL ?>/" class="sidebar-logo">GOLER<span class="logo-accent">⚽</span></a>
            </div>
            <nav class="sidebar-nav">
                <a href="<?= BASE_URL ?>/admin" class="sidebar-link <?= basename($_SERVER['REQUEST_URI']) === 'admin' ? 'active' : '' ?>">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/partidos" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'partidos') !== false ? 'active' : '' ?>">
                    <i data-lucide="calendar"></i>
                    <span>Partidos</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/equipos" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'equipos') !== false ? 'active' : '' ?>">
                    <i data-lucide="shield"></i>
                    <span>Equipos</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/jugadores" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'jugadores') !== false ? 'active' : '' ?>">
                    <i data-lucide="users"></i>
                    <span>Jugadores</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/gol" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'gol') !== false ? 'active' : '' ?>">
                    <i data-lucide="trophy"></i>
                    <span>Registrar Gol</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/noticias" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'noticias') !== false ? 'active' : '' ?>">
                    <i data-lucide="newspaper"></i>
                    <span>Noticias</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/multimedia" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'multimedia') !== false ? 'active' : '' ?>">
                    <i data-lucide="image"></i>
                    <span>Multimedia</span>
                </a>
                <a href="<?= BASE_URL ?>/admin/usuarios" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'usuarios') !== false ? 'active' : '' ?>">
                    <i data-lucide="user-cog"></i>
                    <span>Usuarios</span>
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="<?= BASE_URL ?>/" class="sidebar-link">
                    <i data-lucide="external-link"></i>
                    <span>Ver sitio web</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="admin-main">
            <header class="admin-header">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i data-lucide="menu"></i>
                </button>
                <div class="admin-header-right">
                    <span class="admin-user">
                        <i data-lucide="user"></i>
                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>
                    </span>
                    <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-ghost btn-sm">Salir</a>
                </div>
            </header>
            
            <div class="admin-content">
                <?php if (!empty($flash)): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info') ?>">
                    <?= htmlspecialchars($flash['message'] ?? '') ?>
                </div>
                <?php endif; ?>
