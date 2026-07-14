<div class="page-header">
    <h1 class="page-title">Gestionar Jugadores</h1>
    <button class="btn btn-gold" onclick="document.getElementById('modalForm').classList.add('open')">+ Nuevo Jugador</button>
</div>

<div class="admin-table-responsive">
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Nombre</th><th>Equipo</th><th>Dorsal</th><th>Posición</th><th>Nacimiento</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($jugadores as $j): ?>
            <tr>
                <td><?= $j['id_jugador'] ?></td>
                <td><?= htmlspecialchars($j['nombre']) ?></td>
                <td><?= htmlspecialchars($j['equipo_nombre'] ?? '-') ?></td>
                <td class="td-center"><?= (int)$j['dorsal'] ?></td>
                <td><?= htmlspecialchars($j['posicion']) ?></td>
                <td><?= $j['fecha_nacimiento'] ? date('d/m/Y', strtotime($j['fecha_nacimiento'])) : '-' ?></td>
                <td class="td-actions">
                    <button class="btn-icon-sm btn-edit" onclick='editJugador(<?= json_encode($j) ?>)'><i data-lucide="pencil"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="modalForm">
    <div class="modal">
        <div class="modal-header"><h3>Jugador</h3><button class="modal-close" onclick="document.getElementById('modalForm').classList.remove('open')">&times;</button></div>
        <form method="POST" action="<?= BASE_URL ?>/admin/jugadores/guardar" class="modal-body">
            <?= $this->csrfField() ?>
            <input type="hidden" name="id" id="form_id">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Equipo</label><select name="id_equipo" class="form-input" required><?php foreach($equipos as $e): ?><option value="<?= $e['id_equipo'] ?>"><?= htmlspecialchars($e['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Dorsal</label><input type="number" name="dorsal" class="form-input" min="1" max="99" required></div>
                <div class="form-group"><label class="form-label">Posición</label><select name="posicion" class="form-input" required><option value="Portero">Portero</option><option value="Defensa">Defensa</option><option value="Mediocampista">Mediocampista</option><option value="Delantero">Delantero</option></select></div>
                <div class="form-group"><label class="form-label">Fecha de Nacimiento</label><input type="date" name="fecha_nacimiento" class="form-input"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-gold">Guardar</button></div>
        </form>
    </div>
</div>

<script>
function editJugador(j) {
    document.getElementById('form_id').value = j.id_jugador;
    document.querySelector('[name="id_equipo"]').value = j.id_equipo || '';
    document.querySelector('[name="nombre"]').value = j.nombre;
    document.querySelector('[name="dorsal"]').value = j.dorsal;
    document.querySelector('[name="posicion"]').value = j.posicion;
    document.querySelector('[name="fecha_nacimiento"]').value = j.fecha_nacimiento || '';
    document.getElementById('modalForm').classList.add('open');
}
</script>
