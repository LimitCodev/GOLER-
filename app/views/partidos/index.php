<style>
.match-round-header {
    display: flex; align-items: center; gap: 12px;
    margin: 2rem 0 1rem;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--border);
}
.match-round-header:first-of-type { margin-top: 0; }
.match-round-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    background: var(--gold-dim);
    color: var(--gold);
    font-size: 1.1rem;
    flex-shrink: 0;
}
.match-round-title {
    font-family: var(--font-display);
    font-size: clamp(1rem, 2.5vw, 1.4rem);
    color: var(--fg);
}
.match-round-count {
    font-size: 10px; color: var(--muted);
    font-family: var(--font-mono);
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-left: auto;
}
.match-date-header {
    display: flex; align-items: center; gap: 10px;
    margin: 1.25rem 0 0.5rem;
    padding: 8px 0;
}
.match-date-label {
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--gold);
    font-family: var(--font-mono);
    white-space: nowrap;
}
.match-date-line {
    flex: 1; height: 1px;
    background: var(--border);
}
.fixture-row { cursor: default; }
.fixture-group-badge {
    font-size: 9px; padding: 2px 8px;
    border-radius: 4px;
    background: rgba(255,255,255,0.04);
    color: var(--muted);
    font-family: var(--font-mono);
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    white-space: nowrap;
    flex-shrink: 0;
}
.match-info {
    display: none;
    align-items: center; gap: 6px;
    font-size: 10px; color: var(--muted);
    margin-top: 4px;
    font-family: var(--font-mono);
}
.match-info svg { width: 10px; height: 10px; flex-shrink: 0; }
.badge { font-family: var(--font-mono); letter-spacing: 0.08em; }
.badge-programado { color: var(--gold); background: rgba(255,201,60,0.08); border: 1px solid var(--gold-border); }
.badge-finalizado { color: var(--muted); border: 1px solid var(--border); background: rgba(255,255,255,0.03); }
.badge-en_curso { background: var(--liveBg); color: var(--live); border: 1px solid var(--liveBorder); }
.page-subtitle {
    font-size: 0.875rem; color: var(--fgDim);
    margin-top: -1.25rem; margin-bottom: 2rem;
    max-width: 560px; line-height: 1.6;
}
.match-counter {
    display: flex; align-items: center; gap: 16px;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}
.match-counter-item {
    display: flex; align-items: center; gap: 6px;
    padding: 6px 14px;
    border-radius: 9999px;
    background: var(--card);
    border: 1px solid var(--border);
    font-size: 11px; color: var(--muted);
    font-family: var(--font-mono);
}
.match-counter-item strong {
    color: var(--gold); font-weight: 700;
}
@media (min-width: 769px) {
    .fixture-stadium { display: flex !important; }
    .match-info { display: flex !important; }
}
</style>

<section class="section page-enter">
    <div class="ghost-number">03</div>
    <div class="container">
        <div class="section-label">
            <div class="section-label-line"></div>
            <span>Calendario de Partidos</span>
            <div class="section-label-line section-label-line-fill"></div>
        </div>
        <h1 class="page-title reveal-text">CALENDARIO DE PARTIDOS</h1>
        <p class="page-subtitle">Todos los 104 partidos del Mundial FIFA 2026 — Estados Unidos, Canadá y México. Desde la fase de grupos hasta la final en MetLife Stadium.</p>

        <div class="match-counter">
            <div class="match-counter-item"><strong>104</strong> partidos</div>
            <div class="match-counter-item"><strong>48</strong> selecciones</div>
            <div class="match-counter-item"><strong>16</strong> sedes</div>
            <div class="match-counter-item"><strong>11</strong> jun — <strong>19</strong> jul</div>
        </div>

        <div class="filter-buttons mb-8">
            <button class="filter-btn active" data-filter="all">Todos</button>
            <button class="filter-btn" data-filter="fase_grupos">Fase de Grupos</button>
            <button class="filter-btn" data-filter="ronda_32">Ronda de 32</button>
            <button class="filter-btn" data-filter="octavos">Octavos</button>
            <button class="filter-btn" data-filter="cuartos">Cuartos</button>
            <button class="filter-btn" data-filter="semifinal">Semifinal</button>
            <button class="filter-btn" data-filter="final">Final</button>
        </div>

        <div class="fixture-list" id="fixtureList">

<?php
$fase_map = [
    'Fase de Grupos' => 'fase_grupos',
    'Ronda de 32' => 'ronda_32',
    'Octavos de Final' => 'octavos',
    'Cuartos de Final' => 'cuartos',
    'Semifinal' => 'semifinal',
    'Tercer Puesto' => 'final',
    'Final' => 'final',
];

$fase_icon = [
    'Fase de Grupos' => '⚽',
    'Ronda de 32' => '🏆',
    'Octavos de Final' => '🏆',
    'Cuartos de Final' => '🏆',
    'Semifinal' => '🏆',
    'Tercer Puesto' => '🏆',
    'Final' => '🏆',
];

$grupo_label = [
    'Fase de Grupos' => 'Grupo',
    'Ronda de 32' => 'R32',
    'Octavos de Final' => 'OCT',
    'Cuartos de Final' => 'QF',
    'Semifinal' => 'SF',
    'Tercer Puesto' => '3°',
    'Final' => 'FIN',
];

$badge_label = [
    'programado' => 'Programado',
    'finalizado' => 'Finalizado',
    'en_curso' => 'En Vivo',
];

$partidos_por_fase = [];
foreach ($partidos as $p) {
    $fase = $p['fase_nombre'];
    if (!isset($partidos_por_fase[$fase])) {
        $partidos_por_fase[$fase] = [];
    }
    $partidos_por_fase[$fase][] = $p;
}

$fase_order = array_keys($fase_map);

foreach ($fase_order as $fase_nombre) {
    if (!isset($partidos_por_fase[$fase_nombre]) || empty($partidos_por_fase[$fase_nombre])) {
        continue;
    }
    $matches = $partidos_por_fase[$fase_nombre];
    $icon = $fase_icon[$fase_nombre] ?? '⚽';
    $status_key = $fase_map[$fase_nombre] ?? 'fase_grupos';
    $count = count($matches);
    $fecha_min = $matches[0]['fecha'];
    $fecha_max = end($matches)['fecha'];
    $ronda_abbr = strtoupper(substr($grupo_label[$fase_nombre], 0, 3));

    $meses = [1=>'Ene',2=>'Feb',3=>'Mar',4=>'Abr',5=>'May',6=>'Jun',7=>'Jul',8=>'Ago',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dic'];
    $d1 = new DateTime($fecha_min);
    $d2 = new DateTime($fecha_max);
    $rango = $d1->format('d') . ' ' . $meses[(int)$d1->format('m')] . ' — ' . $d2->format('d') . ' ' . $meses[(int)$d2->format('m')];
?>

<div class="match-round-header">
    <div class="match-round-icon"><?= $icon ?></div>
    <div class="match-round-title"><?= strtoupper($fase_nombre) ?></div>
    <div class="match-round-count"><?= $count ?> partidos · <?= $rango ?></div>
</div>

<?php
    $fechas_vistas = [];
    foreach ($matches as $p) {
        $fecha = $p['fecha'];
        if (!in_array($fecha, $fechas_vistas)) {
            $fechas_vistas[] = $fecha;
            $fd = new DateTime($fecha);
            $fecha_label = $fd->format('d') . ' ' . $meses[(int)$fd->format('m')] . ' ' . $fd->format('Y');
?>
<div class="match-date-header"><span class="match-date-label"><?= $fecha_label ?></span><div class="match-date-line"></div></div>
<?php
        }

        $has_score = ($p['estado'] === 'finalizado' || $p['estado'] === 'en_curso')
                     && $p['marcador_local'] !== null && $p['marcador_visitante'] !== null;
        $score_text = $has_score ? $p['marcador_local'] . ' - ' . $p['marcador_visitante'] : 'VS';

        $badge_cls = 'badge-' . ($p['estado'] ?? 'programado');
        $badge_txt = $badge_label[$p['estado']] ?? 'Programado';

        $grupo_display = $grupo_label[$fase_nombre] ?? '';
        if ($fase_nombre === 'Fase de Grupos' && !empty($p['grupo_nombre'])) {
            $grupo_display = $p['grupo_nombre'];
        }
?>
<div class="fixture-row" data-status="<?= $status_key ?>" data-phase="<?= htmlspecialchars($fase_nombre) ?>">
    <div class="fixture-date"><div class="fixture-date-day"><?= $fd->format('d') . ' ' . $meses[(int)$fd->format('m')] ?></div><div class="fixture-date-time"><?= htmlspecialchars($grupo_display) ?></div></div>
    <div class="fixture-divider"></div>
    <div class="fixture-teams">
        <div class="fixture-team fixture-team-right"><span class="fixture-team-name"><?= htmlspecialchars($p['equipo_local_nombre']) ?></span><span class="fixture-team-flag"><?= get_flag($p['equipo_local_nombre'] ?? '') ?></span></div>
        <span class="fixture-vs"><?= $score_text ?></span>
        <div class="fixture-team"><span class="fixture-team-flag"><?= get_flag($p['equipo_visitante_nombre'] ?? '') ?></span><span class="fixture-team-name"><?= htmlspecialchars($p['equipo_visitante_nombre']) ?></span></div>
    </div>
    <div class="fixture-meta">
        <span class="fixture-stadium"><i data-lucide="map-pin"></i><?= htmlspecialchars($p['estadio_nombre']) ?></span>
        <span class="badge <?= $badge_cls ?>"><?= $badge_txt ?></span>
    </div>
</div>
<?php
    }
}
?>

        </div>
    </div>
</section>
