<section class="section page-enter">
    <div class="container">
        <div class="section-label"><div class="section-label-line"></div><span>Últimas Noticias</span><div class="section-label-line section-label-line-fill"></div></div>
        <h1 class="page-title reveal-text">NOTICIAS</h1>

        <div class="news-grid-full">
            <?php if (!empty($noticias)): foreach ($noticias as $i => $n): ?>
            <a href="<?= BASE_URL ?>/noticias/<?= $n['id_noticia'] ?>" class="news-card-full <?= $i === 0 ? 'news-card-featured' : '' ?> gsap-reveal" data-delay="<?= $i * 0.08 ?>">
                <div class="news-card-full-img">
                    <img src="<?= $n['imagen'] ? BASE_URL . '/uploads/' . htmlspecialchars($n['imagen']) : 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=600&h=400&fit=crop' ?>" alt="<?= htmlspecialchars($n['titulo']) ?>" loading="lazy">
                </div>
                <div class="news-card-full-content">
                    <span class="news-date"><?= date('d M Y', strtotime($n['fecha_publicacion'])) ?></span>
                    <h3 class="news-card-full-title"><?= htmlspecialchars($n['titulo']) ?></h3>
                    <p class="news-card-full-excerpt"><?= htmlspecialchars(mb_substr(strip_tags($n['contenido']), 0, 120)) ?>...</p>
                </div>
            </a>
            <?php endforeach; else: ?>
            <div class="empty-state"><i data-lucide="newspaper" class="empty-icon"></i><p>No hay noticias disponibles</p></div>
            <?php endif; ?>
        </div>
    </div>
</section>
