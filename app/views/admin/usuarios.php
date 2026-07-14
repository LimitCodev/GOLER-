<div class="page-header">
    <h1 class="page-title">Gestionar Usuarios</h1>
    <button class="btn btn-gold" onclick="document.getElementById('modalForm').classList.add('open')">+ Nuevo Usuario</button>
</div>

<div class="admin-table-responsive">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= $u['id_usuario'] ?></td>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="badge badge-sm"><?= htmlspecialchars($u['rol_nombre'] ?? 'Usuario') ?></span></td>
                <td class="td-actions">
                    <button class="btn-icon-sm btn-edit" onclick='editUsuario(<?= json_encode($u) ?>)'><i data-lucide="pencil"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modalForm">
    <div class="modal">
        <div class="modal-header"><h3>Usuario</h3><button class="modal-close" onclick="document.getElementById('modalForm').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= BASE_URL ?>/admin/usuarios/guardar" class="modal-body">
            <?= $this->csrfField() ?>
            <input type="hidden" name="id" id="form_id">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-input" id="form_password" placeholder="Dejar vacío para mantener"></div>
                <div class="form-group"><label class="form-label">Rol</label><select name="id_rol" class="form-input" required><?php foreach($roles as $r): ?><option value="<?= $r['id_rol'] ?>"><?= htmlspecialchars($r['nombre']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-gold">Guardar</button></div>
        </form>
    </div>
</div>

<script>
function editUsuario(u) {
    document.getElementById('form_id').value = u.id_usuario;
    document.querySelector('[name="nombre"]').value = u.nombre;
    document.querySelector('[name="email"]').value = u.email;
    document.getElementById('form_password').value = '';
    document.getElementById('form_password').placeholder = 'Dejar vacío para mantener';
    document.querySelector('[name="id_rol"]').value = u.id_rol || '';
    document.getElementById('modalForm').classList.add('open');
}
</script>
