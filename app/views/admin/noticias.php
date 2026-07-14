<div class="page-header">
    <h1 class="page-title">Gestionar Noticias</h1>
    <button class="btn btn-gold" onclick="document.getElementById('modalForm').classList.add('open')">+ Nueva Noticia</button>
</div>

<div class="admin-table-responsive">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Título</th><th>Autor</th><th>Fecha</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($noticias as $n): ?>
            <tr>
                <td><?= $n['id_noticia'] ?></td>
                <td><?= htmlspecialchars($n['titulo']) ?></td>
                <td><?= htmlspecialchars($n['autor_nombre'] ?? '-') ?></td>
                <td><?= date('d/m/Y H:i', strtotime($n['fecha_publicacion'])) ?></td>
                <td class="td-actions">
                    <button class="btn-icon-sm btn-edit" onclick='editNoticia(<?= json_encode($n) ?>)'><i data-lucide="pencil"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modalForm">
    <div class="modal">
        <div class="modal-header"><h3>Noticia</h3><button class="modal-close" onclick="document.getElementById('modalForm').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= BASE_URL ?>/admin/noticias/guardar" class="modal-body" enctype="multipart/form-data">
            <?= $this->csrfField() ?>
            <input type="hidden" name="id" id="form_id">
            <div class="form-grid">
                <div class="form-group form-group-full"><label class="form-label">Título</label><input type="text" name="titulo" class="form-input" required></div>
                <div class="form-group form-group-full"><label class="form-label">Contenido</label><textarea name="contenido" class="form-input form-textarea" rows="6" required></textarea></div>
                <div class="form-group"><label class="form-label">Imagen</label><input type="file" name="imagen" class="form-input" accept="image/*"></div>
                <div class="form-group"><label class="form-label">Autor</label><select name="id_usuario" class="form-input"><option value="">Seleccionar</option><?php foreach($usuarios as $u): ?><option value="<?= $u['id_usuario'] ?>"><?= htmlspecialchars($u['nombre']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-gold">Guardar</button></div>
        </form>
    </div>
</div>

<script>
function editNoticia(n) {
    document.getElementById('form_id').value = n.id_noticia;
    document.querySelector('[name="titulo"]').value = n.titulo;
    document.querySelector('[name="contenido"]').value = n.contenido;
    document.querySelector('[name="id_usuario"]').value = n.id_usuario || '';
    document.getElementById('modalForm').classList.add('open');
}
</script>
