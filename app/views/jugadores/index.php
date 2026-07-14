<section class="section page-enter">
    <div class="container">
        <div class="section-label"><div class="section-label-line"></div><span>Jugadores</span><div class="section-label-line section-label-line-fill"></div></div>
        <h1 class="page-title reveal-text">JUGADORES</h1>

        <div class="players-grid-full">
            <?php if (!empty($jugadores)): foreach ($jugadores as $i => $j): ?>
            <a href="<?= BASE_URL ?>/jugadores/<?= $j['id_jugador'] ?>" class="player-card tilt-card gsap-reveal" data-delay="<?= ($i % 12) * 0.05 ?>">
                <div class="player-card-dorsal">#<?= $j['dorsal'] ?></div>
                <div class="player-card-info">
                    <h4 class="player-card-name"><?= htmlspecialchars($j['nombre']) ?></h4>
                    <span class="player-card-pos"><?= htmlspecialchars($j['posicion']) ?></span>
                    <span class="player-card-team"><?= htmlspecialchars($j['equipo_nombre'] ?? '') ?></span>
                </div>
            </a>
            <?php endforeach; else: ?>
            <div class="empty-state"><i data-lucide="users" class="empty-icon"></i><p>No hay jugadores registrados</p></div>
            <?php endif; ?>
        </div>
    </div>
</section>
