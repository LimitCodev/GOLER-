<?php $p = $partido; ?>
<section class="section page-enter">
    <div class="container container-sm">
        <a href="<?= BASE_URL ?>/partidos" class="back-link"><i data-lucide="arrow-left"></i> Volver a partidos</a>

        <div class="match-detail-card gsap-reveal">
            <div class="match-detail-phase"><?= htmlspecialchars($p['fase_nombre'] ?? 'Fase de Grupos') ?></div>

            <div class="match-detail-teams">
                <div class="match-detail-team">
                    <div class="match-detail-flag"><?= get_flag($p['equipo_local_nombre'] ?? '') ?></div>
                    <h2 class="match-detail-name"><?= htmlspecialchars($p['equipo_local_nombre'] ?? '') ?></h2>
                </div>
                <div class="match-detail-score">
                    <span><?= (int)($p['marcador_local'] ?? 0) ?></span>
                    <span class="match-detail-score-sep">-</span>
                    <span><?= (int)($p['marcador_visitante'] ?? 0) ?></span>
                </div>
                <div class="match-detail-team">
                    <div class="match-detail-flag"><?= get_flag($p['equipo_visitante_nombre'] ?? '') ?></div>
                    <h2 class="match-detail-name"><?= htmlspecialchars($p['equipo_visitante_nombre'] ?? '') ?></h2>
                </div>
            </div>

            <div class="match-detail-info">
                <div class="detail-info-item"><i data-lucide="calendar"></i> <?= date('d/m/Y', strtotime($p['fecha'])) ?></div>
                <div class="detail-info-item"><i data-lucide="clock"></i> <?= htmlspecialchars($p['hora'] ?? '') ?></div>
                <div class="detail-info-item"><i data-lucide="map-pin"></i> <?= htmlspecialchars($p['estadio_nombre'] ?? '') ?></div>
                <div class="detail-info-item"><i data-lucide="circle-dot"></i> <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $p['estado'] ?? ''))) ?></div>
            </div>
        </div>

        <?php if (!empty($p['goles'])): ?>
        <div class="detail-section gsap-reveal">
            <h3 class="detail-section-title">Goles</h3>
            <div class="goals-list">
                <?php foreach ($p['goles'] as $gol): ?>
                <div class="goal-item">
                    <span class="goal-minute"><?= (int)$gol['minuto'] ?>'</span>
                    <span class="goal-icon">⚽</span>
                    <span class="goal-player"><?= htmlspecialchars($gol['jugador_nombre'] ?? '') ?></span>
                    <span class="goal-type badge-sm"><?= htmlspecialchars($gol['tipo_gol'] ?? '') ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($p['tarjetas'])): ?>
        <div class="detail-section gsap-reveal">
            <h3 class="detail-section-title">Tarjetas</h3>
            <div class="cards-list">
                <?php foreach ($p['tarjetas'] as $tarjeta): ?>
                <div class="card-item">
                    <span class="card-minute"><?= (int)$tarjeta['minuto'] ?>'</span>
                    <span class="card-icon card-<?= in_array($tarjeta['tipo'] ?? '', ['amarilla','roja']) ? $tarjeta['tipo'] : 'amarilla' ?>"><?= ($tarjeta['tipo'] ?? '') === 'amarilla' ? '🟨' : '🟥' ?></span>
                    <span class="card-player"><?= htmlspecialchars($tarjeta['jugador_nombre'] ?? '') ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
