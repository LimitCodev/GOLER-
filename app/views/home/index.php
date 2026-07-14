<!-- Scroll-to-top on page load -->
<script>
if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
window.scrollTo(0, 0);
</script>

<!-- ═══════════════════════════════════════════════════════════════════════════
     HERO
     ═══════════════════════════════════════════════════════════════════════════ -->
<section class="hero" id="inicio">
    <div class="hero-bg">
        <div class="hero-bg-image" data-parallax="0.3"></div>
        <div class="hero-vignette"></div>
        <div class="hero-grid-lines"></div>
        <div class="hero-edge-left"></div>
        <div class="hero-edge-right"></div>
    </div>

    <div class="hero-float hero-float-1" data-parallax="0.1">⚽</div>
    <div class="hero-float hero-float-2" data-parallax="0.15">⚽</div>
    <div class="hero-float hero-float-3" data-parallax="0.08">⚽</div>

    <div class="hero-content">
        <div class="hero-badge">
            <span class="live-badge"><span class="live-dot"></span>EN VIVO</span>
            <span class="hero-date">Semifinales · 14-15 Julio 2026</span>
        </div>

        <h1 class="hero-title">
            <span class="hero-title-line reveal-text">COPA DEL</span>
            <span class="hero-title-line hero-title-gold reveal-text">MUNDO 2026</span>
        </h1>

        <div class="hero-hosts">
            <span>🇺🇸 Estados Unidos</span>
            <span class="dot">·</span>
            <span>🇨🇦 Canadá</span>
            <span class="dot">·</span>
            <span>🇲🇽 México</span>
        </div>

        <div class="hero-ctas">
            <a href="#partidos" class="btn btn-gold btn-lg">
                <i data-lucide="play" class="btn-icon"></i>
                Ver Partidos
            </a>
            <a href="#estadisticas" class="btn btn-outline btn-lg">
                Estadísticas
                <i data-lucide="chevron-right" class="btn-icon"></i>
            </a>
        </div>

        <div class="hero-stats" id="heroStats">
            <div class="hero-stat">
                <div class="hero-stat-icon"><i data-lucide="users"></i></div>
                <div class="hero-stat-label">Equipos</div>
                <div class="hero-stat-number count-up" data-target="<?= (int)($stats['totalEquipos'] ?? 0) ?>">0</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-icon"><i data-lucide="calendar"></i></div>
                <div class="hero-stat-label">Partidos</div>
                <div class="hero-stat-number count-up" data-target="<?= (int)($stats['totalPartidos'] ?? 0) ?>">0</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-icon"><i data-lucide="map-pin"></i></div>
                <div class="hero-stat-label">Jugadores</div>
                <div class="hero-stat-number count-up" data-target="<?= (int)($stats['totalJugadores'] ?? 0) ?>">0</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-icon"><i data-lucide="trophy"></i></div>
                <div class="hero-stat-label">Goles</div>
                <div class="hero-stat-number count-up" data-target="<?= (int)($stats['totalGoles'] ?? 0) ?>">0</div>
            </div>
        </div>
    </div>

    <div class="scroll-cue">
        <span class="scroll-cue-text">Scroll</span>
        <div class="scroll-cue-line"></div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════════════
     PARTIDOS — En Vivo + Próximos
     ═══════════════════════════════════════════════════════════════════════════ -->
<section class="section" id="partidos">
    <div class="ghost-number">01</div>
    <div class="container">
        <div class="section-label">
            <div class="section-label-line"></div>
            <span>Fase Eliminatoria</span>
            <div class="section-label-line section-label-line-fill"></div>
        </div>

        <div class="section-header">
            <h2 class="section-title reveal-text">CUARTOS DE FINAL</h2>
            <a href="<?= BASE_URL ?>/partidos" class="section-link">
                Ver todos <i data-lucide="arrow-right"></i>
            </a>
        </div>

        <div class="matches-scroll">
            <?php
            $allMatches = array_merge($partidosEnVivo ?? [], $proximosPartidos ?? []);
            $allMatches = array_slice($allMatches, 0, 8);
            foreach ($allMatches as $p):
                $isLive = ($p['estado'] ?? '') === 'en_vivo';
                $isEnded = ($p['estado'] ?? '') === 'finalizado';
                $statusClass = $isLive ? 'match-status-live' : ($isEnded ? 'match-status-ended' : 'match-status-upcoming');
                $statusLabel = $isLive ? 'EN VIVO' : ($isEnded ? 'Finalizado' : 'Próximo');
                $phaseLabel = $p['fase_nombre'] ?? ('G. ' . ($p['grupo_nombre'] ?? ''));
                $dateLabel = $p['fecha'] ?? '';
            ?>
            <a href="<?= BASE_URL ?>/partidos/<?= $p['id_partido'] ?>" style="text-decoration:none;color:inherit">
                <div class="match-card tilt-card">
                    <div class="match-card-header">
                        <span class="match-phase"><?= htmlspecialchars($phaseLabel) ?> · <?= htmlspecialchars($dateLabel) ?></span>
                        <?php if ($isLive): ?>
                            <span class="live-badge"><span class="live-dot"></span>EN VIVO</span>
                        <?php else: ?>
                            <span class="match-status-badge <?= $statusClass ?>"><?= $statusLabel ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="match-card-teams">
                        <div class="match-team">
                            <div class="match-team-flag"><?= get_flag($p['equipo_local_nombre'] ?? '') ?></div>
                            <div class="match-team-name"><?= htmlspecialchars($p['equipo_local_nombre'] ?? '') ?></div>
                            <div class="match-team-goals"><?= $p['marcador_local'] ?? '-' ?></div>
                        </div>
                        <div class="match-score">
                            <span class="match-score-number"><?= $p['marcador_local'] ?? '-' ?></span>
                            <span class="match-score-sep"><?= $isEnded ? '-' : 'vs' ?></span>
                            <span class="match-score-number"><?= $p['marcador_visitante'] ?? '-' ?></span>
                            <?php if ($isLive): ?>
                                <div class="match-minute match-minute-live">HOY</div>
                            <?php elseif ($isEnded): ?>
                                <div class="match-minute">FIN</div>
                            <?php else: ?>
                                <div class="match-minute"><?= htmlspecialchars($p['hora'] ?? $dateLabel) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="match-team">
                            <div class="match-team-flag"><?= get_flag($p['equipo_visitante_nombre'] ?? '') ?></div>
                            <div class="match-team-name"><?= htmlspecialchars($p['equipo_visitante_nombre'] ?? '') ?></div>
                            <div class="match-team-goals"><?= $p['marcador_visitante'] ?? '-' ?></div>
                        </div>
                    </div>
                    <div class="match-card-footer">
                        <i data-lucide="map-pin" class="match-footer-icon"></i>
                        <?= htmlspecialchars($p['estadio_nombre'] ?? '') ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════════════
     GRUPOS — Tabla de posiciones
     ═══════════════════════════════════════════════════════════════════════════ -->
<section class="section section-dark" id="grupos">
    <div class="ghost-number">02</div>
    <div class="container">
        <div class="section-label">
            <div class="section-label-line"></div>
            <span>Fase de Grupos</span>
            <div class="section-label-line section-label-line-fill"></div>
        </div>

        <div class="section-header">
            <h2 class="section-title reveal-text">TABLA DE POSICIONES</h2>
        </div>

        <div class="groups-grid">
            <?php
            $grupos = [];
            foreach ($estadisticasEquipos ?? [] as $eq) {
                $grupos[$eq['grupo_nombre']][] = $eq;
            }
            foreach ($grupos as &$grupo) {
                usort($grupo, function($a, $b) {
                    if ($b['puntos'] != $a['puntos']) return $b['puntos'] - $a['puntos'];
                    if ($b['diferencia_goles'] != $a['diferencia_goles']) return $b['diferencia_goles'] - $a['diferencia_goles'];
                    return $b['goles_favor'] - $a['goles_favor'];
                });
            }
            unset($grupo);
            ksort($grupos);
            foreach ($grupos as $groupId => $equiposGrupo):
                $totalPJ = $equiposGrupo[0]['partidos_jugados'] ?? 3;
            ?>
            <div class="group-table">
                <div class="group-table-header">
                    <span class="group-table-name">GRUPO <?= htmlspecialchars($groupId) ?></span>
                    <span class="group-table-count"><?= $totalPJ ?> partidos</span>
                </div>
                <table class="group-table-body">
                    <thead>
                        <tr>
                            <th class="th-team">Equipo</th>
                            <th class="th-stat">PJ</th>
                            <th class="th-stat">G</th>
                            <th class="th-stat">E</th>
                            <th class="th-stat">P</th>
                            <th class="th-stat">DG</th>
                            <th class="th-stat th-pts">Pts</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($equiposGrupo as $i => $team):
                            $dg = $team['diferencia_goles'];
                            $isAdv = $i < 2;
                        ?>
                        <tr class="<?= $isAdv ? 'qualified' : 'eliminated' ?>" style="border-left: 2px solid <?= $isAdv ? ($i === 0 ? 'var(--gold)' : 'var(--green)') : 'transparent' ?>;">
                            <td class="td-team">
                                <span class="team-position <?= $i < 2 ? 'position-' . ($i+1) : '' ?>"><?= $i+1 ?></span>
                                <span class="team-flag-small"><?= get_flag($team['equipo_nombre'] ?? '') ?></span>
                                <span class="team-name-small"><?= htmlspecialchars($team['equipo_nombre']) ?></span>
                            </td>
                            <td class="td-stat"><?= $team['partidos_jugados'] ?></td>
                            <td class="td-stat"><?= $team['ganados'] ?></td>
                            <td class="td-stat"><?= $team['empatados'] ?></td>
                            <td class="td-stat"><?= $team['perdidos'] ?></td>
                            <td class="td-stat <?= $dg > 0 ? 'positive' : ($dg < 0 ? 'negative' : '') ?>"><?= $dg > 0 ? '+' . $dg : $dg ?></td>
                            <td class="td-stat td-pts"><?= $team['puntos'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="groups-legend">
            <div class="legend-item"><div class="legend-dot" style="background: var(--gold)"></div>1° — Clasifica</div>
            <div class="legend-item"><div class="legend-dot" style="background: var(--green)"></div>2° — Clasifica</div>
            <div class="legend-item"><div class="legend-dot" style="background: rgba(255,255,255,0.08)"></div>Eliminado</div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════════════
     SEMIFINALISTAS
     ═══════════════════════════════════════════════════════════════════════════ -->
<section class="section" id="equipos">
    <div class="ghost-number">03</div>
    <div class="container">
        <div class="section-label">
            <div class="section-label-line"></div>
            <span>Semifinalistas</span>
            <div class="section-label-line section-label-line-fill"></div>
        </div>

        <h2 class="section-title reveal-text mb-10">LOS 4 ÚLTIMOS EN PIE</h2>

        <div class="team-selector">
            <div class="team-buttons" id="teamButtons">
                <?php
                $semifinalistas = $equiposDestacados ?? [];
                usort($semifinalistas, function($a, $b) {
                    return ($a['ranking_fifa'] ?? 999) - ($b['ranking_fifa'] ?? 999);
                });
                $semifinalistas = array_slice($semifinalistas, 0, 4);
                foreach ($semifinalistas as $i => $team):
                    $ptsEquipo = 0;
                    foreach ($estadisticasEquipos ?? [] as $est) {
                        if ($est['equipo_nombre'] === $team['nombre']) {
                            $ptsEquipo = $est['puntos'];
                            break;
                        }
                    }
                ?>
                <button class="team-btn <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>" data-flag="<?= get_flag($team['nombre'] ?? '') ?>" data-name="<?= htmlspecialchars($team['nombre']) ?>" data-group="<?= htmlspecialchars($team['grupo_nombre']) ?>" data-pts="<?= $ptsEquipo ?>" data-rank="<?= $team['ranking_fifa'] ?>">
                    <span class="team-btn-flag"><?= get_flag($team['nombre'] ?? '') ?></span>
                    <span class="team-btn-name"><?= htmlspecialchars($team['nombre']) ?></span>
                    <span class="team-btn-info">G.<?= htmlspecialchars($team['grupo_nombre']) ?> · <?= $ptsEquipo ?>pts</span>
                </button>
                <?php endforeach; ?>
            </div>

            <div class="team-detail" id="teamDetail">
                <div class="team-detail-flag" id="teamDetailFlag"><?= get_flag($semifinalistas[0]['nombre'] ?? '') ?></div>
                <div class="team-detail-info">
                    <div class="team-detail-header">
                        <h3 class="team-detail-name" id="teamDetailName"><?= strtoupper(htmlspecialchars($semifinalistas[0]['nombre'] ?? '')) ?></h3>
                        <span class="team-detail-phase">SEMIFINAL</span>
                    </div>
                    <p class="team-detail-desc">Entrenador: <?= htmlspecialchars($semifinalistas[0]['entrenador_nombre'] ?? 'N/D') ?>. Confederación: <?= htmlspecialchars($semifinalistas[0]['confederacion'] ?? 'N/D') ?>. País: <?= htmlspecialchars($semifinalistas[0]['pais_nombre'] ?? 'N/D') ?>.</p>
                    <div class="team-detail-stats">
                        <div class="detail-stat">
                            <div class="detail-stat-label">Fase</div>
                            <div class="detail-stat-value">Semifinal</div>
                        </div>
                        <div class="detail-stat">
                            <div class="detail-stat-label">Grupo</div>
                            <div class="detail-stat-value" id="teamDetailGroup"><?= htmlspecialchars($semifinalistas[0]['grupo_nombre'] ?? '') ?></div>
                        </div>
                        <div class="detail-stat">
                            <div class="detail-stat-label">Puntos</div>
                            <div class="detail-stat-value" id="teamDetailPts"><?= $ptsEquipo ?? 0 ?></div>
                        </div>
                        <div class="detail-stat">
                            <div class="detail-stat-label">FIFA</div>
                            <div class="detail-stat-value" id="teamDetailRank">#<?= $semifinalistas[0]['ranking_fifa'] ?? '' ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════════════
     ESTADÍSTICAS — Goleadores
     ═══════════════════════════════════════════════════════════════════════════ -->
<section class="section section-dark" id="estadisticas">
    <div class="ghost-number">04</div>
    <div class="container">
        <div class="section-label">
            <div class="section-label-line"></div>
            <span>Estadísticas del Torneo</span>
            <div class="section-label-line section-label-line-fill"></div>
        </div>

        <h2 class="section-title reveal-text mb-12">DATOS Y CIFRAS</h2>

        <div class="stats-grid">
            <div class="stats-card">
                <div class="stats-card-header">
                    <span class="stats-card-label">Clasificación</span>
                    <h3 class="stats-card-title">Bota de Oro — Goleadores</h3>
                </div>
                <div class="scorer-list">
                    <?php
                    $maxGoals = 1;
                    if (!empty($goleadores)) {
                        $maxGoals = $goleadores[0]['goles'] ?: 1;
                    }
                    foreach ($goleadores ?? [] as $i => $scorer):
                        $fullName = trim(($scorer['jugador_nombre'] ?? '') . ' ' . ($scorer['jugador_apellido'] ?? ''));
                        $countryLabel = trim(($scorer['pais_nombre'] ?? '') . ' ' . ($scorer['equipo_nombre'] ?? ''));
                    ?>
                    <div class="scorer-bar" data-delay="<?= $i * 0.09 ?>">
                        <span class="scorer-rank <?= $i < 3 ? 'scorer-rank-medal-' . ($i+1) : '' ?>"><?= $i+1 ?></span>
                        <div class="scorer-info">
                            <div class="scorer-name"><?= htmlspecialchars($fullName) ?></div>
                            <div class="scorer-country"><?= htmlspecialchars($countryLabel) ?></div>
                        </div>
                        <div class="scorer-bars">
                            <div class="scorer-bar-row">
                                <div class="bar-label">Goles</div>
                                <div class="bar-track"><div class="bar-fill bar-fill-gold" data-width="<?= ($maxGoals > 0 ? ($scorer['goles']/$maxGoals)*100 : 0) ?>" style="width: 0%"></div></div>
                                <div class="bar-value"><?= $scorer['goles'] ?></div>
                            </div>
                            <div class="scorer-bar-row">
                                <div class="bar-label">Asist.</div>
                                <div class="bar-track"><div class="bar-fill bar-fill-green" data-width="<?= ($maxGoals > 0 ? ($scorer['asistencias']/$maxGoals)*100 : 0) ?>" style="width: 0%"></div></div>
                                <div class="bar-value"><?= $scorer['asistencias'] ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="stats-charts">
                <div class="stats-card">
                    <div class="stats-card-header">
                        <span class="stats-card-label">Gráfico</span>
                        <h3 class="stats-card-title">Top 6 Goleadores</h3>
                    </div>
                    <div class="chart-container">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                <div class="stats-card">
                    <div class="stats-card-header">
                        <span class="stats-card-label">Distribución</span>
                        <h3 class="stats-card-title">Goles por Confederación</h3>
                    </div>
                    <div class="chart-container chart-container-pie">
                        <canvas id="pieChart"></canvas>
                        <div class="chart-legend" id="pieLegend"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════════════
     CALENDARIO / FIXTURE
     ═══════════════════════════════════════════════════════════════════════════ -->
<section class="section" id="calendario">
    <div class="ghost-number">05</div>
    <div class="container">
        <div class="section-label">
            <div class="section-label-line"></div>
            <span>Calendario</span>
            <div class="section-label-line section-label-line-fill"></div>
        </div>

        <div class="section-header">
            <h2 class="section-title reveal-text">FIXTURE COMPLETO</h2>
            <div class="filter-buttons" id="filterButtons">
                <button class="filter-btn active" data-filter="all">Todos</button>
                <button class="filter-btn" data-filter="live">En Vivo</button>
                <button class="filter-btn" data-filter="upcoming">Próximos</button>
                <button class="filter-btn" data-filter="ended">Finalizados</button>
            </div>
        </div>

        <div class="fixture-list" id="fixtureList">
            <?php
            $allFixtures = array_merge($partidosEnVivo ?? [], $proximosPartidos ?? []);
            foreach ($allFixtures as $i => $fx):
                $fxEstado = $fx['estado'] ?? 'programado';
                $fxIsLive = $fxEstado === 'en_vivo';
                $fxIsEnded = $fxEstado === 'finalizado';
                $fxStatus = $fxIsLive ? 'live' : ($fxIsEnded ? 'ended' : 'upcoming');
                $fxStatusClass = $fxIsLive ? 'live' : ($fxIsEnded ? 'ended' : 'upcoming');
                $fxPhase = $fx['fase_nombre'] ?? ($fx['grupo_nombre'] ? 'G.' . $fx['grupo_nombre'] : '');
                $fxIsFinal = stripos($fxPhase, 'final') !== false && stripos($fxPhase, 'semifinal') === false && stripos($fxPhase, 'cuartos') === false;
                $fxTeamA = $fx['equipo_local_nombre'] ?? 'TBD';
                $fxTeamB = $fx['equipo_visitante_nombre'] ?? 'TBD';
            ?>
            <a href="<?= BASE_URL ?>/partidos/<?= $fx['id_partido'] ?>" style="text-decoration:none;color:inherit">
                <div class="fixture-row <?= $fxIsFinal ? 'fixture-final' : '' ?>" data-status="<?= $fxStatus ?>">
                    <div class="fixture-date">
                        <div class="fixture-date-day"><?= htmlspecialchars($fx['fecha'] ?? '') ?></div>
                        <div class="fixture-date-time"><?= htmlspecialchars($fx['hora'] ?? '—') ?></div>
                    </div>
                    <div class="fixture-divider"></div>
                    <div class="fixture-teams">
                        <div class="fixture-team fixture-team-right">
                            <span class="fixture-team-name"><?= htmlspecialchars($fxTeamA) ?></span>
                            <span class="fixture-team-flag"><?= get_flag($fxTeamA) ?></span>
                        </div>
                        <span class="fixture-vs">VS</span>
                        <div class="fixture-team">
                            <span class="fixture-team-flag"><?= get_flag($fxTeamB) ?></span>
                            <span class="fixture-team-name"><?= htmlspecialchars($fxTeamB) ?></span>
                        </div>
                    </div>
                    <div class="fixture-meta">
                        <span class="fixture-stadium"><i data-lucide="map-pin"></i><?= htmlspecialchars($fx['estadio_nombre'] ?? '') ?></span>
                        <span class="fixture-status badge-<?= $fxStatusClass ?>"><?= $fxIsLive ? 'EN VIVO' : ($fxIsEnded ? 'Finalizado' : 'Próximo') ?></span>
                        <span class="fixture-phase-badge <?= $fxIsFinal ? 'fixture-phase-final' : '' ?>"><?= htmlspecialchars($fxPhase) ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════════════
     NOTICIAS
     ═══════════════════════════════════════════════════════════════════════════ -->
<section class="section section-dark" id="noticias">
    <div class="ghost-number">06</div>
    <div class="container">
        <div class="section-label">
            <div class="section-label-line"></div>
            <span>Noticias</span>
            <div class="section-label-line section-label-line-fill"></div>
        </div>

        <div class="section-header">
            <h2 class="section-title reveal-text">ÚLTIMA HORA</h2>
            <a href="<?= BASE_URL ?>/noticias" class="section-link">
                Ver todas <i data-lucide="arrow-right"></i>
            </a>
        </div>

        <div class="news-grid">
            <?php
            $noticias = $noticiasRecientes ?? [];
            $featured = !empty($noticias) ? $noticias[0] : null;
            $rest = array_slice($noticias, 1);
            ?>

            <?php if ($featured): ?>
            <div class="news-featured">
                <div class="news-featured-img">
                    <?php if (!empty($featured['imagen'])): ?>
                        <img src="<?= htmlspecialchars($featured['imagen']) ?>" alt="<?= htmlspecialchars($featured['titulo']) ?>" loading="lazy">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=900&h=500&fit=crop&auto=format" alt="<?= htmlspecialchars($featured['titulo']) ?>" loading="lazy">
                    <?php endif; ?>
                </div>
                <div class="news-featured-overlay"></div>
                <div class="news-featured-content">
                    <span class="news-category" style="--cat-color: var(--gold)">Noticia</span>
                    <h3 class="news-featured-title"><?= htmlspecialchars($featured['titulo']) ?></h3>
                    <p class="news-featured-excerpt"><?= htmlspecialchars(mb_strimwidth($featured['contenido'] ?? '', 0, 200, '...')) ?></p>
                    <span class="news-date"><?= htmlspecialchars($featured['fecha_publicacion'] ?? '') ?></span>
                </div>
            </div>
            <?php endif; ?>

            <div class="news-sidebar">
                <?php foreach ($rest as $i => $article): ?>
                <div class="news-card">
                    <div class="news-card-img">
                        <?php if (!empty($article['imagen'])): ?>
                            <img src="<?= htmlspecialchars($article['imagen']) ?>" alt="<?= htmlspecialchars($article['titulo']) ?>" loading="lazy">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=200&h=200&fit=crop&auto=format" alt="<?= htmlspecialchars($article['titulo']) ?>" loading="lazy">
                        <?php endif; ?>
                    </div>
                    <div class="news-card-content">
                        <span class="news-category news-category-sm" style="--cat-color: var(--gold)">Noticia</span>
                        <h4 class="news-card-title"><?= htmlspecialchars($article['titulo']) ?></h4>
                        <span class="news-date"><?= htmlspecialchars($article['fecha_publicacion'] ?? '') ?></span>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="news-admin-cta">
                    <div class="admin-cta-icon"><i data-lucide="trophy"></i></div>
                    <div>
                        <p class="admin-cta-title">Panel Administrativo</p>
                        <p class="admin-cta-desc">CRUD completo de partidos, goles, jugadores, multimedia y triggers SQL.</p>
                    </div>
                    <a href="<?= BASE_URL ?>/auth/login" class="btn btn-gold btn-sm">
                        Acceder <i data-lucide="arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Chart.js home page charts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var barCtx = document.getElementById('barChart');
    if (barCtx) {
        new Chart(barCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: [<?php
                    $topSix = array_slice($goleadores ?? [], 0, 6);
                    echo implode(', ', array_map(function($s) {
                        $first = trim($s['jugador_nombre'] ?? '');
                        $last = trim($s['jugador_apellido'] ?? '');
                        $initial = !empty($last) ? substr($last, 0, 1) . '.' : '';
                        return "'" . addslashes($first . ' ' . $initial) . "'";
                    }, $topSix));
                ?>],
                datasets: [
                    { label: 'Goles', data: [<?= implode(', ', array_map(function($s) { return (int)$s['goles']; }, $topSix)) ?>], backgroundColor: '#FFC93C', borderRadius: 4 },
                    { label: 'Asistencias', data: [<?= implode(', ', array_map(function($s) { return (int)$s['asistencias']; }, $topSix)) ?>], backgroundColor: '#0B6E4F', borderRadius: 4 }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1A1A2E', titleColor: '#F0EDE8', bodyColor: '#F0EDE8', borderColor: 'rgba(255,201,60,0.12)', borderWidth: 1, padding: 12, cornerRadius: 12 } },
                scales: { x: { grid: { color: 'rgba(255,255,255,0.03)' }, ticks: { color: '#5C5C7A', font: { family: 'JetBrains Mono', size: 10 } } }, y: { grid: { display: false }, ticks: { color: '#F0EDE8', font: { size: 11 } } } }
            }
        });
    }
    var pieCtx = document.getElementById('pieChart');
    if (pieCtx) {
        var pieData = <?= json_encode(array_map(fn($c) => ['name' => $c['nombre'], 'value' => (int)$c['total'], 'color' => ['UEFA'=>'#FFC93C','CONMEBOL'=>'#0B6E4F','CONCACAF'=>'#F0EDE8','CAF'=>'#A78BFA','AFC'=>'#34D399','OFC'=>'#F97316'][$c['nombre']] ?? '#666'], $confederaciones ?? [])) ?>;
        var confColors = { 'UEFA': '#FFC93C', 'CONMEBOL': '#0B6E4F', 'CONCACAF': '#F0EDE8', 'CAF': '#A78BFA', 'AFC': '#34D399', 'OFC': '#F97316' };
        new Chart(pieCtx.getContext('2d'), {
            type: 'doughnut',
            data: { labels: pieData.map(function(d){ return d.name; }), datasets: [{ data: pieData.map(function(d){ return d.value; }), backgroundColor: pieData.map(function(d){ return d.color; }), borderWidth: 0, padding: 2 }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1A1A2E', titleColor: '#F0EDE8', bodyColor: '#F0EDE8', borderColor: 'rgba(255,201,60,0.12)', borderWidth: 1, padding: 12, cornerRadius: 12 } } }
        });
        var legendEl = document.getElementById('pieLegend');
        if (legendEl) {
            pieData.forEach(function(d) {
                legendEl.innerHTML += '<div class="legend-row"><div class="legend-dot" style="background:' + d.color + '"></div><span class="legend-name">' + d.name + '</span><span class="legend-value">' + d.value + '</span></div>';
            });
            var totalGoles = <?= (int)($stats['totalGoles'] ?? 236) ?>;
            legendEl.innerHTML += '<div class="legend-total"><span>Total goles</span><span class="legend-total-value">' + totalGoles + '</span></div>';
        }
    }
});
</script>
