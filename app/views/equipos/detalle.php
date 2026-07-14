<?php $e = $equipo; ?>
<section class="section page-enter">
    <div class="container">
        <a href="<?= BASE_URL ?>/equipos" class="back-link"><i data-lucide="arrow-left"></i> Volver a equipos</a>

        <div class="equipo-hero gsap-reveal">
            <div class="equipo-hero-flag">🏳️</div>
            <div class="equipo-hero-info">
                <h1 class="equipo-hero-name"><?= $e['nombre'] ?></h1>
                <div class="equipo-hero-meta">
                    <span class="badge">Grupo <?= $e['nombre_grupo'] ?? '-' ?></span>
                    <span class="badge">FIFA #<?= $e['ranking_fifa'] ?? '-' ?></span>
                </div>
                <?php if (!empty($e['entrenador_nombre'])): ?>
                <p class="equipo-entrenador">Entrenador: <?= $e['entrenador_nombre'] ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($e['jugadores'])): ?>
        <div class="detail-section gsap-reveal">
            <h3 class="detail-section-title">Plantilla</h3>
            <div class="players-grid">
                <?php foreach ($e['jugadores'] as $jugador): ?>
                <a href="<?= BASE_URL ?>/jugadores/<?= $jugador['id_jugador'] ?>" class="player-card-sm">
                    <span class="player-dorsal"><?= $jugador['dorsal'] ?></span>
                    <span class="player-name-sm"><?= $jugador['nombre'] ?></span>
                    <span class="player-pos"><?= $jugador['posicion'] ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
