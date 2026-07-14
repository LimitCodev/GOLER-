<div class="page-header">
    <h1 class="page-title">Gestionar Equipos</h1>
    <button class="btn btn-gold" onclick="document.getElementById('modalForm').classList.add('open')">+ Nuevo Equipo</button>
</div>

<div class="admin-table-responsive">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Nombre</th><th>Grupo</th><th>Entrenador</th><th>Ranking FIFA</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($equipos as $e): ?>
            <tr>
                <td><?= $e['id_equipo'] ?></td>
                <td><?= htmlspecialchars($e['nombre']) ?></td>
                <td><?= htmlspecialchars($e['grupo_nombre'] ?? '-') ?></td>
                <td><?= htmlspecialchars($e['entrenador_nombre'] ?? '-') ?></td>
                <td><?= (int)($e['ranking_fifa'] ?? 0) ?></td>
                <td class="td-actions">
                    <button class="btn-icon-sm btn-edit" onclick='editEquipo(<?= json_encode($e) ?>)'><i data-lucide="pencil"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modalForm">
    <div class="modal">
        <div class="modal-header"><h3>Equipo</h3><button class="modal-close" onclick="document.getElementById('modalForm').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= BASE_URL ?>/admin/equipos/guardar" class="modal-body">
            <?= $this->csrfField() ?>
            <input type="hidden" name="id" id="form_id">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">País</label><select name="id_pais" class="form-input" required><?php foreach($paises as $p): ?><option value="<?= $p['id_pais'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Nombre del Equipo</label><input type="text" name="nombre" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Grupo</label><select name="id_grupo" class="form-input"><option value="">Ninguno</option><?php foreach($grupos as $g): ?><option value="<?= $g['id_grupo'] ?>"><?= htmlspecialchars($g['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Entrenador</label><select name="id_entrenador" class="form-input"><option value="">Ninguno</option><?php foreach($entrenadores as $ent): ?><option value="<?= $ent['id_entrenador'] ?>"><?= htmlspecialchars($ent['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Ranking FIFA</label><input type="number" name="ranking_fifa" class="form-input" min="1"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-gold">Guardar</button></div>
        </form>
    </div>
</div>

<script>
function editEquipo(e) {
    document.getElementById('form_id').value = e.id_equipo;
    document.querySelector('[name="id_pais"]').value = e.id_pais || '';
    document.querySelector('[name="nombre"]').value = e.nombre;
    document.querySelector('[name="id_grupo"]').value = e.id_grupo || '';
    document.querySelector('[name="id_entrenador"]').value = e.id_entrenador || '';
    document.querySelector('[name="ranking_fifa"]').value = e.ranking_fifa || '';
    document.getElementById('modalForm').classList.add('open');
}
</script>
