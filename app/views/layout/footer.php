    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo">GOLER<span class="logo-accent">⚽</span></div>
                    <p class="footer-desc">Sistema web informativo del Mundial de Fútbol 2026. Arquitectura MVC con PHP 8 y MySQL. 20 tablas relacionales con triggers y procedimientos almacenados.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link">Twitter · X</a>
                        <a href="#" class="social-link">Instagram</a>
                        <a href="#" class="social-link">YouTube</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4 class="footer-title">Secciones</h4>
                    <ul class="footer-list">
                        <li><a href="<?= BASE_URL ?>/partidos">Partidos</a></li>
                        <li><a href="<?= BASE_URL ?>/equipos">Equipos</a></li>
                        <li><a href="<?= BASE_URL ?>/jugadores">Jugadores</a></li>
                        <li><a href="<?= BASE_URL ?>/estadisticas">Estadísticas</a></li>
                        <li><a href="<?= BASE_URL ?>/noticias">Noticias</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4 class="footer-title">Sistema</h4>
                    <ul class="footer-list">
                        <li><a href="<?= BASE_URL ?>/auth/login">Admin Panel</a></li>
                        <li><a href="#">Login</a></li>
                        <li><a href="#">Base de Datos</a></li>
                        <li><a href="#">Triggers SQL</a></li>
                        <li><a href="#">Documentación</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4 class="footer-title">Tecnologías</h4>
                    <ul class="footer-list tech-list">
                        <li>PHP 8.2</li>
                        <li>MySQL 8.0</li>
                        <li>GSAP + ScrollTrigger</li>
                        <li>Chart.js</li>
                        <li>Swiper.js</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="footer-copy">GOLER⚽ © 2026 · Proyecto Final · MVC + PHP 8 + MySQL · 20 Tablas</p>
                <div class="footer-status">
                    <span class="status-dot"></span>
                    <span>Sistema operativo</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/animations.js"></script>
</body>
</html>
