<?php

class Tarjeta {
    private $db;
    private $table = 'tarjetas';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT t.*,
                    j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    e.nombre AS equipo_nombre,
                    p.fecha AS partido_fecha
             FROM {$this->table} t
             LEFT JOIN jugadores j ON t.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON t.id_equipo = e.id_equipo
             LEFT JOIN partidos p ON t.id_partido = p.id_partido
             ORDER BY t.minuto DESC"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT t.*,
                    j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    e.nombre AS equipo_nombre,
                    p.fecha AS partido_fecha
             FROM {$this->table} t
             LEFT JOIN jugadores j ON t.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON t.id_equipo = e.id_equipo
             LEFT JOIN partidos p ON t.id_partido = p.id_partido
             WHERE t.id_tarjeta = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_tarjeta = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_tarjeta = ?', [$id]);
    }
}
