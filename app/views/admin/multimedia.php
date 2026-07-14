<div class="page-header">
    <h1 class="page-title">Gestionar Multimedia</h1>
    <button class="btn btn-gold" onclick="document.getElementById('modalForm').classList.add('open')">+ Nuevo Archivo</button>
</div>

<div class="admin-table-responsive">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Partido</th><th>Tipo</th><th>URL</th><th>Descripción</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($multimedia as $m): ?>
            <tr>
                <td><?= $m['id_multimedia'] ?></td>
                <td><?= htmlspecialchars($m['partido_descripcion'] ?? 'Sin partido') ?></td>
                <td><span class="badge badge-sm"><?= htmlspecialchars($m['tipo']) ?></span></td>
                <td class="td-truncate"><?= htmlspecialchars($m['url']) ?></td>
                <td><?= htmlspecialchars($m['descripcion'] ?? '-') ?></td>
                <td class="td-actions">
                    <button class="btn-icon-sm btn-edit" onclick='editMultimedia(<?= json_encode($m) ?>)'><i data-lucide="pencil"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modalForm">
    <div class="modal">
        <div class="modal-header"><h3>Multimedia</h3><button class="modal-close" onclick="document.getElementById('modalForm').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= BASE_URL ?>/admin/multimedia/guardar" class="modal-body">
            <?= $this->csrfField() ?>
            <input type="hidden" name="id" id="form_id">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Partido</label><select name="id_partido" class="form-input" required><?php foreach($partidos as $p): ?><option value="<?= $p['id_partido'] ?>"><?= htmlspecialchars($p['equipo_local_nombre'] . ' vs ' . $p['equipo_visitante_nombre'] . ' (' . date('d/m/Y', strtotime($p['fecha'])) . ')') ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Tipo</label><select name="tipo" class="form-input" required><option value="imagen">Imagen</option><option value="video">Video</option><option value="galeria">Galería</option></select></div>
                <div class="form-group form-group-full"><label class="form-label">URL</label><input type="url" name="url" class="form-input" required placeholder="https://..."></div>
                <div class="form-group form-group-full"><label class="form-label">Descripción</label><input type="text" name="descripcion" class="form-input"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-gold">Guardar</button></div>
        </form>
    </div>
</div>

<script>
function editMultimedia(m) {
    document.getElementById('form_id').value = m.id_multimedia;
    document.querySelector('[name="id_partido"]').value = m.id_partido;
    document.querySelector('[name="tipo"]').value = m.tipo;
    document.querySelector('[name="url"]').value = m.url;
    document.querySelector('[name="descripcion"]').value = m.descripcion || '';
    document.getElementById('modalForm').classList.add('open');
}
</script>
