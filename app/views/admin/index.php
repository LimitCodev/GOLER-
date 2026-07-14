<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Resumen del sistema GOLERO</p>
</div>

<div class="stats-grid-admin">
    <div class="stat-admin-card"><div class="stat-admin-icon" style="background:rgba(255,201,60,0.12);color:var(--gold)"><i data-lucide="shield"></i></div><div class="stat-admin-value"><?= $stats['equipos'] ?? 0 ?></div><div class="stat-admin-label">Equipos</div></div>
    <div class="stat-admin-card"><div class="stat-admin-icon" style="background:rgba(11,110,79,0.12);color:var(--green)"><i data-lucide="users"></i></div><div class="stat-admin-value"><?= $stats['jugadores'] ?? 0 ?></div><div class="stat-admin-label">Jugadores</div></div>
    <div class="stat-admin-card"><div class="stat-admin-icon" style="background:rgba(96,165,250,0.12);color:#60A5FA"><i data-lucide="calendar"></i></div><div class="stat-admin-value"><?= $stats['partidos'] ?? 0 ?></div><div class="stat-admin-label">Partidos</div></div>
    <div class="stat-admin-card"><div class="stat-admin-icon" style="background:rgba(248,113,113,0.12);color:#F87171"><i data-lucide="trophy"></i></div><div class="stat-admin-value"><?= $stats['goles'] ?? 0 ?></div><div class="stat-admin-label">Goles</div></div>
    <div class="stat-admin-card"><div class="stat-admin-icon" style="background:rgba(167,139,250,0.12);color:#A78BFA"><i data-lucide="newspaper"></i></div><div class="stat-admin-value"><?= $stats['noticias'] ?? 0 ?></div><div class="stat-admin-label">Noticias</div></div>
    <div class="stat-admin-card"><div class="stat-admin-icon" style="background:rgba(52,211,153,0.12);color:#34D399"><i data-lucide="user-cog"></i></div><div class="stat-admin-value"><?= $stats['usuarios'] ?? 0 ?></div><div class="stat-admin-label">Usuarios</div></div>
</div>

<div class="admin-section">
    <h2 class="admin-section-title">Últimos Partidos</h2>
    <div class="admin-table-responsive">
        <table class="admin-table">
            <thead><tr><th>Local</th><th>Marcador</th><th>Visitante</th><th>Fecha</th><th>Estado</th></tr></thead>
            <tbody>
                <?php foreach (array_slice($ultimosPartidos, 0, 8) as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['equipo_local_nombre']) ?></td>
                    <td class="td-center"><strong><?= (int)$p['marcador_local'] ?> - <?= (int)$p['marcador_visitante'] ?></strong></td>
                    <td><?= htmlspecialchars($p['equipo_visitante_nombre']) ?></td>
                    <td><?= date('d/m/Y', strtotime($p['fecha'])) ?></td>
                    <td><span class="badge badge-<?= in_array($p['estado'] ?? '', ['programado','finalizado','en_curso','aplazado']) ? $p['estado'] : 'programado' ?>"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $p['estado'] ?? ''))) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="admin-shortcuts">
    <a href="<?= BASE_URL ?>/admin/partidos" class="admin-shortcut"><i data-lucide="calendar"></i>Gestionar Partidos</a>
    <a href="<?= BASE_URL ?>/admin/equipos" class="admin-shortcut"><i data-lucide="shield"></i>Gestionar Equipos</a>
    <a href="<?= BASE_URL ?>/admin/jugadores" class="admin-shortcut"><i data-lucide="users"></i>Gestionar Jugadores</a>
    <a href="<?= BASE_URL ?>/admin/gol" class="admin-shortcut"><i data-lucide="trophy"></i>Registrar Gol</a>
    <a href="<?= BASE_URL ?>/admin/noticias" class="admin-shortcut"><i data-lucide="newspaper"></i>Gestionar Noticias</a>
    <a href="<?= BASE_URL ?>/admin/multimedia" class="admin-shortcut"><i data-lucide="image"></i>Multimedia</a>
    <a href="<?= BASE_URL ?>/admin/usuarios" class="admin-shortcut"><i data-lucide="user-cog"></i>Usuarios</a>
</div>
