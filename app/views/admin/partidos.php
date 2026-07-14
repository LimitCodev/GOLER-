<div class="page-header">
    <h1 class="page-title">Gestionar Partidos</h1>
    <button class="btn btn-gold" onclick="document.getElementById('modalForm').classList.add('open')">+ Nuevo Partido</button>
</div>

<div class="admin-table-responsive">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Local</th><th>Marcador</th><th>Visitante</th><th>Estadio</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($partidos as $p): ?>
            <tr>
                <td><?= $p['id_partido'] ?></td>
                <td><?= htmlspecialchars($p['equipo_local_nombre']) ?></td>
                <td class="td-center"><strong><?= (int)$p['marcador_local'] ?> - <?= (int)$p['marcador_visitante'] ?></strong></td>
                <td><?= htmlspecialchars($p['equipo_visitante_nombre']) ?></td>
                <td><?= htmlspecialchars($p['estadio_nombre'] ?? '-') ?></td>
                <td><?= date('d/m/Y', strtotime($p['fecha'])) ?></td>
                <td><span class="badge badge-<?= in_array($p['estado'] ?? '', ['programado','finalizado','en_curso','aplazado']) ? $p['estado'] : 'programado' ?>"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $p['estado'] ?? ''))) ?></span></td>
                <td class="td-actions">
                    <button class="btn-icon-sm btn-edit" onclick='editPartido(<?= json_encode($p) ?>)'><i data-lucide="pencil"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modalForm">
    <div class="modal">
        <div class="modal-header"><h3>Partido</h3><button class="modal-close" onclick="document.getElementById('modalForm').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= BASE_URL ?>/admin/partidos/guardar" class="modal-body">
            <?= $this->csrfField() ?>
            <input type="hidden" name="id" id="form_id">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Equipo Local</label><select name="id_equipo_local" class="form-input" required><?php foreach($equipos as $e): ?><option value="<?= $e['id_equipo'] ?>"><?= htmlspecialchars($e['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Equipo Visitante</label><select name="id_equipo_visitante" class="form-input" required><?php foreach($equipos as $e): ?><option value="<?= $e['id_equipo'] ?>"><?= htmlspecialchars($e['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Estadio</label><select name="id_estadio" class="form-input"><?php foreach($estadios as $e): ?><option value="<?= $e['id_estadio'] ?>"><?= htmlspecialchars($e['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Grupo</label><select name="id_grupo" class="form-input"><option value="">Ninguno</option><?php foreach($grupos as $g): ?><option value="<?= $g['id_grupo'] ?>"><?= htmlspecialchars($g['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Fase</label><select name="id_fase" class="form-input"><option value="">Ninguna</option><?php foreach($fases as $f): ?><option value="<?= $f['id_fase'] ?>"><?= htmlspecialchars($f['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Fecha</label><input type="date" name="fecha" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Hora</label><input type="time" name="hora" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Marcador Local</label><input type="number" name="marcador_local" class="form-input" min="0" value="0"></div>
                <div class="form-group"><label class="form-label">Marcador Visitante</label><input type="number" name="marcador_visitante" class="form-input" min="0" value="0"></div>
                <div class="form-group"><label class="form-label">Estado</label><select name="estado" class="form-input"><option value="programado">Programado</option><option value="en_curso">En Curso</option><option value="finalizado">Finalizado</option><option value="aplazado">Aplazado</option></select></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-gold">Guardar</button></div>
        </form>
    </div>
</div>

<script>
function editPartido(p) {
    document.getElementById('form_id').value = p.id_partido;
    document.querySelector('[name="id_equipo_local"]').value = p.id_equipo_local;
    document.querySelector('[name="id_equipo_visitante"]').value = p.id_equipo_visitante;
    document.querySelector('[name="id_estadio"]').value = p.id_estadio || '';
    document.querySelector('[name="id_grupo"]').value = p.id_grupo || '';
    document.querySelector('[name="id_fase"]').value = p.id_fase || '';
    document.querySelector('[name="fecha"]').value = p.fecha;
    document.querySelector('[name="hora"]').value = p.hora;
    document.querySelector('[name="marcador_local"]').value = p.marcador_local;
    document.querySelector('[name="marcador_visitante"]').value = p.marcador_visitante;
    document.querySelector('[name="estado"]').value = p.estado;
    document.getElementById('modalForm').classList.add('open');
}
</script>
