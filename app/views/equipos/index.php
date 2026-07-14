<!-- ═══════════════════════════════════════════════════════════════════════════
     EQUIPOS — 48 Selecciones del Mundial FIFA 2026
     ═══════════════════════════════════════════════════════════════════════════ -->

<?php
$flags = [
    'Mexico'             => '🇲🇽',
    'Sudafrica'          => '🇿🇦',
    'Corea del Sur'      => '🇰🇷',
    'Chequia'            => '🇨🇿',
    'Suiza'              => '🇨🇭',
    'Canada'             => '🇨🇦',
    'Bosnia y Herzegovina' => '🇧🇦',
    'Catar'              => '🇶🇦',
    'Brasil'             => '🇧🇷',
    'Marruecos'          => '🇲🇦',
    'Escocia'            => "\u{1F3F4}\u{E0067}\u{E0062}\u{E0073}\u{E0063}\u{E0074}\u{E007F}",
    'Haiti'              => '🇭🇹',
    'Estados Unidos'     => '🇺🇸',
    'Australia'          => '🇦🇺',
    'Paraguay'           => '🇵🇾',
    'Turquia'            => '🇹🇷',
    'Alemania'           => '🇩🇪',
    'Costa de Marfil'    => '🇨🇮',
    'Ecuador'            => '🇪🇨',
    'Curazao'            => '🇨🇼',
    'Paises Bajos'       => '🇳🇱',
    'Japon'              => '🇯🇵',
    'Suecia'             => '🇸🇪',
    'Tunez'              => '🇹🇳',
    'Belgica'            => '🇧🇪',
    'Egipto'             => '🇪🇬',
    'Iran'               => '🇮🇷',
    'Nueva Zelanda'      => '🇳🇿',
    'Espana'             => '🇪🇸',
    'Cabo Verde'         => '🇨🇻',
    'Uruguay'            => '🇺🇾',
    'Arabia Saudita'     => '🇸🇦',
    'Francia'            => '🇫🇷',
    'Noruega'            => '🇳🇴',
    'Senegal'            => '🇸🇳',
    'Irak'               => '🇮🇶',
    'Argentina'          => '🇦🇷',
    'Austria'            => '🇦🇹',
    'Argelia'            => '🇩🇿',
    'Jordania'           => '🇯🇴',
    'Colombia'           => '🇨🇴',
    'Portugal'           => '🇵🇹',
    'RD Congo'           => '🇨🇩',
    'Uzbekistan'         => '🇺🇿',
    'Inglaterra'         => "\u{1F3F4}\u{E0067}\u{E0062}\u{E0065}\u{E006E}\u{E0067}\u{E007F}",
    'Croacia'            => '🇭🇷',
    'Ghana'              => '🇬🇭',
    'Panama'             => '🇵🇦',
];

$grupo_letras = ['Grupo A','Grupo B','Grupo C','Grupo D','Grupo E','Grupo F','Grupo G','Grupo H','Grupo I','Grupo J','Grupo K','Grupo L'];
$grupos_count = count($grupos ?? []);
$confederaciones_count = 6;
$equipos_count = count($equipos ?? []);
?>

<?php
$equipos_count = count($equipos);
$grupos_count = count($grupos);
$confederaciones_count = 6;
$flags = [
    'Mexico' => '🇲🇽', 'Sudafrica' => '🇿🇦', 'Corea del Sur' => '🇰🇷', 'Chequia' => '🇨🇿',
    'Suiza' => '🇨🇭', 'Canada' => '🇨🇦', 'Bosnia y Herzegovina' => '🇧🇦', 'Catar' => '🇶🇦',
    'Brasil' => '🇧🇷', 'Marruecos' => '🇲🇦',     'Escocia' => "\u{1F3F4}\u{E0067}\u{E0062}\u{E0073}\u{E0063}\u{E0074}\u{E007F}", 'Haiti' => '🇭🇹',
    'Estados Unidos' => '🇺🇸', 'Australia' => '🇦🇺', 'Paraguay' => '🇵🇾', 'Turquia' => '🇹🇷',
    'Alemania' => '🇩🇪', 'Costa de Marfil' => '🇨🇮', 'Ecuador' => '🇪🇨', 'Curazao' => '🇨🇼',
    'Paises Bajos' => '🇳🇱', 'Japon' => '🇯🇵', 'Suecia' => '🇸🇪', 'Tunez' => '🇹🇳',
    'Belgica' => '🇧🇪', 'Egipto' => '🇪🇬', 'Iran' => '🇮🇷', 'Nueva Zelanda' => '🇳🇿',
    'Espana' => '🇪🇸', 'Cabo Verde' => '🇨🇻', 'Uruguay' => '🇺🇾', 'Arabia Saudita' => '🇸🇦',
    'Francia' => '🇫🇷', 'Noruega' => '🇳🇴', 'Senegal' => '🇸🇳', 'Irak' => '🇮🇶',
    'Argentina' => '🇦🇷', 'Austria' => '🇦🇹', 'Argelia' => '🇩🇿', 'Jordania' => '🇯🇴',
    'Colombia' => '🇨🇴', 'Portugal' => '🇵🇹', 'RD Congo' => '🇨🇩', 'Uzbekistan' => '🇺🇿',
    'Inglaterra' => "\u{1F3F4}\u{E0067}\u{E0062}\u{E0065}\u{E006E}\u{E0067}\u{E007F}", 'Croacia' => '🇭🇷', 'Ghana' => '🇬🇭', 'Panama' => '🇵🇦',
];
?>

<style>
/* ── Equipos Page ── */
.equipos-page{background:#080810;min-height:100vh;padding-top:100px}
.equipos-page .section-label{margin-bottom:.5rem}
.equipos-page .page-title{font-family:'Anton',sans-serif;font-size:clamp(2.5rem,6vw,5rem);color:#fff;text-transform:uppercase;letter-spacing:.04em;line-height:1;margin-bottom:.5rem}
.equipos-subtitle{color:rgba(255,255,255,.45);font-family:'Inter',sans-serif;font-size:clamp(.85rem,1.4vw,1.05rem);margin-bottom:2.5rem;font-weight:300}

/* ── Continent Filter ── */
.continent-filter{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:2.5rem;justify-content:center}
.continent-filter .filter-btn{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);color:rgba(255,255,255,.5);font-family:'Inter',sans-serif;font-size:.8rem;font-weight:500;padding:.55rem 1.1rem;border-radius:999px;cursor:pointer;transition:all .25s ease;text-transform:uppercase;letter-spacing:.06em}
.continent-filter .filter-btn:hover{background:rgba(255,255,255,.08);color:rgba(255,255,255,.75);border-color:rgba(255,255,255,.15)}
.continent-filter .filter-btn.active{background:linear-gradient(135deg,#FFC93C,#e6b530);color:#080810;border-color:#FFC93C;font-weight:700;box-shadow:0 0 20px rgba(255,201,60,.2)}

/* ── Teams Grid ── */
.teams-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.25rem}

/* ── Team Card ── */
.team-card{background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);border-radius:16px;padding:1.5rem 1.25rem;position:relative;overflow:hidden;transition:all .35s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;align-items:center;text-align:center;gap:.5rem}
.team-card::before{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(255,201,60,.04) 0%,transparent 40%);opacity:0;transition:opacity .35s ease;pointer-events:none}
.team-card:hover{transform:translateY(-4px);border-color:rgba(255,201,60,.2);box-shadow:0 8px 32px rgba(0,0,0,.4),0 0 0 1px rgba(255,201,60,.08)}
.team-card:hover::before{opacity:1}
.team-card.hidden{display:none}

/* Flag */
.team-card-flag{font-size:3.5rem;line-height:1;margin-bottom:.15rem;filter:drop-shadow(0 2px 8px rgba(0,0,0,.3))}

/* Name */
.team-card-name{font-family:'Anton',sans-serif;font-size:1.1rem;color:#fff;text-transform:uppercase;letter-spacing:.03em;line-height:1.2}

/* Group badge */
.team-card-group{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:rgba(255,201,60,.12);color:#FFC93C;font-family:'JetBrains Mono',monospace;font-size:.7rem;font-weight:700;border:1px solid rgba(255,201,60,.2);margin-top:.1rem}

/* Ranking */
.team-card-ranking{font-family:'JetBrains Mono',monospace;font-size:.72rem;color:rgba(255,255,255,.35);letter-spacing:.04em}
.team-card-ranking strong{color:rgba(255,255,255,.6);font-weight:700}

/* Status badges */
.team-card-status{font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:.25rem .7rem;border-radius:999px;display:inline-block;margin-top:.15rem}
.status--semifinalista{background:linear-gradient(135deg,#FFC93C,#e6b530);color:#080810;box-shadow:0 0 12px rgba(255,201,60,.25)}
.status--cuartos{background:rgba(192,192,192,.15);color:#c0c0c0;border:1px solid rgba(192,192,192,.2)}
.status--octavos{background:rgba(160,160,160,.1);color:#a0a0a0;border:1px solid rgba(160,160,160,.15)}
.status--r32{background:rgba(120,120,120,.1);color:#787878;border:1px solid rgba(120,120,120,.15)}
.status--eliminado{background:rgba(80,80,80,.1);color:#505050;border:1px solid rgba(80,80,80,.15)}

/* Players */
.team-card-players{margin-top:.5rem;border-top:1px solid rgba(255,255,255,.06);padding-top:.5rem;width:100%}
.team-card-players-title{font-size:.55rem;text-transform:uppercase;letter-spacing:.1em;color:rgba(255,255,255,.25);margin-bottom:.35rem;font-weight:600}
.team-card-players-list{font-size:.72rem;color:rgba(255,255,255,.5);line-height:1.55;font-family:'Inter',sans-serif}
.team-card-players-list span{display:inline}

/* Continental accent stripe on card top */
.team-card[data-continent="uefa"]{border-top:2px solid #3b82f6}
.team-card[data-continent="conmebol"]{border-top:2px solid #22c55e}
.team-card[data-continent="concacaf"]{border-top:2px solid #a78bfa}
.team-card[data-continent="caf"]{border-top:2px solid #f97316}
.team-card[data-continent="afc"]{border-top:2px solid #34d399}
.team-card[data-continent="ofc"]{border-top:2px solid #f43f5e}

/* ── Stats counter ── */
.equipos-stats{display:flex;gap:2rem;margin-bottom:2rem;justify-content:center;flex-wrap:wrap}
.equipos-stat{text-align:center}
.equipos-stat-number{font-family:'Anton',sans-serif;font-size:2rem;color:#FFC93C;line-height:1}
.equipos-stat-label{font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.3);margin-top:.15rem;font-weight:500}

/* ── No results ── */
.equipos-no-results{grid-column:1/-1;text-align:center;padding:3rem 1rem;color:rgba(255,255,255,.25);font-size:.95rem;display:none}

/* ── Responsive ── */
@media(max-width:1024px){.teams-grid{grid-template-columns:repeat(3,1fr);gap:1rem}.team-card-flag{font-size:3rem}}
@media(max-width:768px){.teams-grid{grid-template-columns:repeat(2,1fr);gap:.85rem}.team-card{padding:1.1rem 1rem}.team-card-flag{font-size:2.5rem}.team-card-name{font-size:.95rem}.continent-filter .filter-btn{font-size:.7rem;padding:.45rem .85rem}.equipos-stats{gap:1.25rem}.equipos-stat-number{font-size:1.5rem}}
@media(max-width:480px){.teams-grid{grid-template-columns:repeat(2,1fr);gap:.65rem}.team-card{padding:.9rem .75rem;border-radius:12px}.team-card-flag{font-size:2.2rem}.team-card-name{font-size:.85rem}.team-card-players{display:none}.equipos-stats{gap:1rem}}
</style>

<section class="section page-enter equipos-page">
    <div class="container">
        <div class="section-label">
            <div class="section-label-line"></div>
            <span>Selecciones</span>
            <div class="section-label-line section-label-line-fill"></div>
        </div>

        <h1 class="page-title reveal-text">SELECCIONES</h1>
        <p class="equipos-subtitle">Las 48 selecciones que disputaron la Copa del Mundo FIFA 2026 en Estados Unidos, Canadá y México</p>

        <!-- Stats -->
        <div class="equipos-stats">
            <div class="equipos-stat">
                <div class="equipos-stat-number"><?= $equipos_count ?></div>
                <div class="equipos-stat-label">Selecciones</div>
            </div>
            <div class="equipos-stat">
                <div class="equipos-stat-number"><?= $grupos_count ?></div>
                <div class="equipos-stat-label">Grupos</div>
            </div>
            <div class="equipos-stat">
                <div class="equipos-stat-number"><?= $confederaciones_count ?></div>
                <div class="equipos-stat-label">Confederaciones</div>
            </div>
        </div>

        <!-- Continent Filter -->
        <div class="continent-filter" id="continentFilter">
            <button class="filter-btn active" data-continent="all">Todos (<?= $equipos_count ?>)</button>
            <button class="filter-btn" data-continent="uefa">UEFA</button>
            <button class="filter-btn" data-continent="conmebol">CONMEBOL</button>
            <button class="filter-btn" data-continent="concacaf">CONCACAF</button>
            <button class="filter-btn" data-continent="caf">CAF</button>
            <button class="filter-btn" data-continent="afc">AFC</button>
            <button class="filter-btn" data-continent="ofc">OFC</button>
        </div>

        <!-- Teams Grid -->
        <div class="teams-grid" id="teamsGrid">

            <?php if (!empty($equipos)): ?>
            <?php foreach ($equipos as $e):
                $continent = strtolower($e['confederacion']);
                $grupo_raw = $e['grupo_nombre'] ?? '';
                $grupo_letra = str_replace('Grupo ', '', $grupo_raw);
                $pais = $e['pais_nombre'] ?? '';
                $flag = $flags[$pais] ?? '🏳️';
                $entrenador = trim(($e['entrenador_nombre'] ?? '') . ' ' . ($e['entrenador_apellido'] ?? ''));
                $ranking = $e['ranking_fifa'] ?? '—';
                $nombre = $e['nombre'] ?? '';
            ?>
            <div class="team-card tilt-card" data-continent="<?= $continent ?>" data-group="<?= $grupo_letra ?>">
                <div class="team-card-flag"><?= $flag ?></div>
                <h3 class="team-card-name"><?= htmlspecialchars($nombre) ?></h3>
                <div class="team-card-group"><?= htmlspecialchars($grupo_letra) ?></div>
                <div class="team-card-ranking">FIFA <strong>#<?= htmlspecialchars((string)$ranking) ?></strong></div>
                <div class="team-card-players">
                    <div class="team-card-players-title">Entrenador</div>
                    <div class="team-card-players-list"><span><?= htmlspecialchars($entrenador) ?></span></div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>

            <!-- No results message -->
            <div class="equipos-no-results" id="noResults">
                No se encontraron selecciones para esta confederación.
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════════════
     EQUIPOS — JavaScript: Continent Filtering
     ═══════════════════════════════════════════════════════════════════════════ -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var filterContainer = document.getElementById('continentFilter');
    var grid = document.getElementById('teamsGrid');
    var noResults = document.getElementById('noResults');
    if (!filterContainer || !grid) return;

    var buttons = filterContainer.querySelectorAll('.filter-btn');
    var cards = grid.querySelectorAll('.team-card');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var continent = this.getAttribute('data-continent');

            buttons.forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');

            var visibleCount = 0;

            cards.forEach(function (card, i) {
                var cardContinent = card.getAttribute('data-continent');
                var show = continent === 'all' || cardContinent === continent;
                card.classList.toggle('hidden', !show);
                if (show) {
                    visibleCount++;
                    card.style.animationDelay = (visibleCount * 0.03) + 's';
                }
            });

            if (noResults) {
                noResults.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });
    });

    /* ── GSAP stagger reveal on scroll ── */
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        gsap.utils.toArray('.team-card:not(.hidden)').forEach(function (card, i) {
            gsap.from(card, {
                y: 30,
                opacity: 0,
                duration: 0.5,
                delay: (i % 8) * 0.06,
                ease: 'power2.out',
                scrollTrigger: { trigger: card, start: 'top 92%', once: true }
            });
        });
    }
});
</script>
