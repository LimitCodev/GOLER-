<?php $n = $noticia; ?>
<section class="section page-enter">
    <div class="container container-sm">
        <a href="<?= BASE_URL ?>/noticias" class="back-link"><i data-lucide="arrow-left"></i> Volver a noticias</a>

        <article class="noticia-full gsap-reveal">
            <div class="noticia-full-meta">
                <span class="news-date"><?= date('d/m/Y H:i', strtotime($n['fecha_publicacion'])) ?></span>
                <?php if (!empty($n['autor_nombre'])): ?>
                <span class="noticia-author">Por <?= htmlspecialchars($n['autor_nombre']) ?></span>
                <?php endif; ?>
            </div>
            <h1 class="noticia-full-title"><?= htmlspecialchars($n['titulo']) ?></h1>
            <?php if ($n['imagen']): ?>
            <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($n['imagen']) ?>" alt="<?= htmlspecialchars($n['titulo']) ?>" class="noticia-full-img" loading="lazy">
            <?php endif; ?>
            <div class="noticia-full-content"><?= nl2br(htmlspecialchars($n['contenido'] ?? '')) ?></div>
        </article>
    </div>
</section>
