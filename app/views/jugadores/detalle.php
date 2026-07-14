<?php $j = $jugador; ?>
<section class="section page-enter">
    <div class="container container-sm">
        <a href="<?= BASE_URL ?>/jugadores" class="back-link"><i data-lucide="arrow-left"></i> Volver a jugadores</a>

        <div class="player-hero gsap-reveal">
            <div class="player-hero-number">#<?= $j['dorsal'] ?></div>
            <div class="player-hero-info">
                <h1 class="player-hero-name"><?= htmlspecialchars($j['nombre']) ?></h1>
                <span class="player-hero-pos"><?= htmlspecialchars($j['posicion']) ?></span>
                <span class="player-hero-team"><?= htmlspecialchars($j['equipo_nombre'] ?? '') ?></span>
            </div>
        </div>

        <?php if (!empty($j['estadisticas'])): ?>
        <div class="player-stats-grid gsap-reveal">
            <div class="player-stat-card"><div class="player-stat-value"><?= $j['estadisticas']['goles_totales'] ?? 0 ?></div><div class="player-stat-label">Goles</div></div>
            <div class="player-stat-card"><div class="player-stat-value"><?= $j['estadisticas']['asistencias'] ?? 0 ?></div><div class="player-stat-label">Asistencias</div></div>
            <div class="player-stat-card"><div class="player-stat-value"><?= $j['estadisticas']['partidos_jugados'] ?? 0 ?></div><div class="player-stat-label">Partidos</div></div>
            <div class="player-stat-card"><div class="player-stat-value"><?= $j['estadisticas']['tarjetas_amarillas'] ?? 0 ?></div><div class="player-stat-label">🟨</div></div>
            <div class="player-stat-card"><div class="player-stat-value"><?= $j['estadisticas']['tarjetas_rojas'] ?? 0 ?></div><div class="player-stat-label">🟥</div></div>
        </div>
        <?php endif; ?>
    </div>
</section>
