<section class="section page-enter">
    <div class="container">
        <div class="section-label"><div class="section-label-line"></div><span>Estadísticas del Torneo</span><div class="section-label-line section-label-line-fill"></div></div>
        <h1 class="page-title reveal-text">ESTADÍSTICAS</h1>

        <div class="stats-summary-grid mb-12">
            <div class="stat-summary-card gsap-reveal"><div class="stat-summary-icon"><i data-lucide="circle-dot"></i></div><div class="stat-summary-value count-up" data-target="<?= $totalGoles ?? 239 ?>">0</div><div class="stat-summary-label">Goles Totales</div></div>
            <div class="stat-summary-card gsap-reveal" data-delay="0.1"><div class="stat-summary-icon"><i data-lucide="calendar"></i></div><div class="stat-summary-value count-up" data-target="<?= $totalPartidos ?? 48 ?>">0</div><div class="stat-summary-label">Partidos Jugados</div></div>
            <div class="stat-summary-card gsap-reveal" data-delay="0.2"><div class="stat-summary-icon"><i data-lucide="trophy"></i></div><div class="stat-summary-value">4.98</div><div class="stat-summary-label">Goles / Partido</div></div>
        </div>

        <div class="stats-grid">
            <div class="stats-card gsap-reveal">
                <div class="stats-card-header"><span class="stats-card-label">Ranking</span><h3 class="stats-card-title">Tabla de Goleadores</h3></div>
                <div class="scorer-list">
                    <?php foreach (($goleadores ?? []) as $i => $g): ?>
                    <div class="scorer-bar gsap-reveal" data-delay="<?= $i * 0.08 ?>">
                        <span class="scorer-rank <?= $i < 3 ? 'scorer-rank-medal-' . ($i+1) : '' ?>"><?= $i+1 ?></span>
                        <div class="scorer-info"><div class="scorer-name"><?= $g['jugador_nombre'] ?> <?= $g['jugador_apellido'] ?? '' ?></div><div class="scorer-country"><?= $g['equipo_nombre'] ?? '' ?></div></div>
                        <?php $max_goles = max(array_column($goleadores, 'goles')) ?: 1; ?>
                        <div class="scorer-bars"><div class="scorer-bar-row"><div class="bar-track"><div class="bar-fill bar-fill-gold" data-width="<?= ($g['goles']/$max_goles)*100 ?>" style="width:0%"></div></div><div class="bar-value"><?= $g['goles'] ?></div></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="stats-charts">
                <div class="stats-card gsap-reveal"><div class="stats-card-header"><span class="stats-card-label">Gráfico</span><h3 class="stats-card-title">Goles por Confederación</h3></div><div class="chart-container"><canvas id="pieChart"></canvas><div class="chart-legend" id="pieLegend"></div></div></div>
            </div>
        </div>
    </div>
</section>
