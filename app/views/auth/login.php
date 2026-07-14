<section class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">GOLER<span class="logo-accent">⚽</span></div>
        <h2 class="auth-title">Iniciar Sesión</h2>
        <p class="auth-subtitle">Acceso al panel administrativo</p>

        <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type'] ?? 'info') ?>"><?= htmlspecialchars($flash['message'] ?? '') ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/auth/login" class="auth-form">
            <?= $this->csrfField() ?>
            <div class="form-group">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-input" required placeholder="admin@golero.com">
            </div>
            <div class="form-group">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-input" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-gold btn-full">Ingresar</button>
        </form>

        <p class="auth-demo">Demo: admin@golero.com / admin123</p>
    </div>
</section>
