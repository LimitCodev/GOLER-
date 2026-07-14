<?php

class Gol {
    private $db;
    private $table = 'goles';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT g.*,
                    j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    e.nombre AS equipo_nombre,
                    p.fecha AS partido_fecha,
                    CONCAT(eq_l.nombre, ' vs ', eq_v.nombre) AS partido_descripcion,
                    eq_l.nombre AS equipo_local_nombre,
                    eq_v.nombre AS equipo_visitante_nombre
             FROM {$this->table} g
             LEFT JOIN jugadores j ON g.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON g.id_equipo = e.id_equipo
             LEFT JOIN partidos p ON g.id_partido = p.id_partido
             LEFT JOIN equipos eq_l ON p.id_equipo_local = eq_l.id_equipo
             LEFT JOIN equipos eq_v ON p.id_equipo_visitante = eq_v.id_equipo
             ORDER BY g.minuto DESC"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT g.*,
                    j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    e.nombre AS equipo_nombre,
                    p.fecha AS partido_fecha
             FROM {$this->table} g
             LEFT JOIN jugadores j ON g.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON g.id_equipo = e.id_equipo
             LEFT JOIN partidos p ON g.id_partido = p.id_partido
             WHERE g.id_gol = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_gol = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_gol = ?', [$id]);
    }
}
