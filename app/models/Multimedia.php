<?php

class Multimedia {
    private $db;
    private $table = 'multimedia';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT m.*,
                    CONCAT(eq_l.nombre, ' vs ', eq_v.nombre) AS partido_descripcion,
                    eq_l.nombre AS equipo_local_nombre,
                    eq_v.nombre AS equipo_visitante_nombre
             FROM {$this->table} m
             LEFT JOIN partidos p ON m.id_partido = p.id_partido
             LEFT JOIN equipos eq_l ON p.id_equipo_local = eq_l.id_equipo
             LEFT JOIN equipos eq_v ON p.id_equipo_visitante = eq_v.id_equipo
             ORDER BY m.created_at DESC"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id_multimedia = ?", [$id]);
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_multimedia = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_multimedia = ?', [$id]);
    }
}
