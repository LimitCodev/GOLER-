<div class="page-header">
    <h1 class="page-title">Registrar Goles</h1>
    <button class="btn btn-gold" onclick="document.getElementById('modalForm').classList.add('open')">+ Nuevo Gol</button>
</div>

<div class="admin-table-responsive">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Partido</th><th>Jugador</th><th>Equipo</th><th>Minuto</th><th>Tipo</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($goles as $g): ?>
            <tr>
                <td><?= $g['id_gol'] ?></td>
                <td><?= htmlspecialchars($g['partido_descripcion'] ?? '-') ?></td>
                <td><?= htmlspecialchars($g['jugador_nombre']) ?> <?= htmlspecialchars($g['jugador_apellido'] ?? '') ?></td>
                <td><?= htmlspecialchars($g['equipo_nombre'] ?? '-') ?></td>
                <td class="td-center"><?= (int)$g['minuto'] ?>'</td>
                <td><span class="badge badge-sm"><?= htmlspecialchars($g['tipo_gol']) ?></span></td>
                <td class="td-actions">
                    <button class="btn-icon-sm btn-edit" onclick='editGol(<?= json_encode($g) ?>)'><i data-lucide="pencil"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modalForm">
    <div class="modal">
        <div class="modal-header"><h3>Gol</h3><button class="modal-close" onclick="document.getElementById('modalForm').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= BASE_URL ?>/admin/gol/guardar" class="modal-body">
            <?= $this->csrfField() ?>
            <input type="hidden" name="id" id="form_id">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Partido</label><select name="id_partido" class="form-input" required><?php foreach($partidos as $p): ?><option value="<?= $p['id_partido'] ?>"><?= htmlspecialchars($p['equipo_local_nombre'] . ' vs ' . $p['equipo_visitante_nombre'] . ' (' . date('d/m/Y', strtotime($p['fecha'])) . ')') ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Jugador</label><select name="id_jugador" class="form-input" required><?php foreach($jugadores as $j): ?><option value="<?= $j['id_jugador'] ?>"><?= htmlspecialchars($j['nombre']) ?> (<?= htmlspecialchars($j['equipo_nombre'] ?? '') ?>)</option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Equipo</label><select name="id_equipo" class="form-input" required><?php foreach($equipos as $e): ?><option value="<?= $e['id_equipo'] ?>"><?= htmlspecialchars($e['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Minuto</label><input type="number" name="minuto" class="form-input" min="0" max="120" required></div>
                <div class="form-group"><label class="form-label">Tipo de Gol</label><select name="tipo_gol" class="form-input" required><option value="normal">Normal</option><option value="penal">Penal</option><option value="tiro_libre">Tiro Libre</option><option value="autogol">Autogol</option><option value="cabezazo">Cabezazo</option></select></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-gold">Guardar</button></div>
        </form>
    </div>
</div>

<script>
function editGol(g) {
    document.getElementById('form_id').value = g.id_gol;
    document.querySelector('[name="id_partido"]').value = g.id_partido;
    document.querySelector('[name="id_jugador"]').value = g.id_jugador;
    document.querySelector('[name="id_equipo"]').value = g.id_equipo;
    document.querySelector('[name="minuto"]').value = g.minuto;
    document.querySelector('[name="tipo_gol"]').value = g.tipo_gol;
    document.getElementById('modalForm').classList.add('open');
}
</script>
