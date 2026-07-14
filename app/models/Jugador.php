<?php

class Jugador {
    private $db;
    private $table = 'jugadores';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT j.*, e.nombre AS equipo_nombre, p.nombre AS pais_nombre
             FROM {$this->table} j
             LEFT JOIN equipos e ON j.id_equipo = e.id_equipo
             LEFT JOIN paises p ON j.id_pais = p.id_pais
             ORDER BY j.apellido, j.nombre"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT j.*, e.nombre AS equipo_nombre, p.nombre AS pais_nombre
             FROM {$this->table} j
             LEFT JOIN equipos e ON j.id_equipo = e.id_equipo
             LEFT JOIN paises p ON j.id_pais = p.id_pais
             WHERE j.id_jugador = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_jugador = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_jugador = ?', [$id]);
    }

    public function getPorEquipo($idEquipo): array {
        return $this->db->fetchAll(
            "SELECT j.*, p.nombre AS pais_nombre
             FROM {$this->table} j
             LEFT JOIN paises p ON j.id_pais = p.id_pais
             WHERE j.id_equipo = ?
             ORDER BY j.dorsal",
            [$idEquipo]
        );
    }

    public function getDetallado($id): ?array {
        $jugador = $this->getById($id);
        if (!$jugador) {
            return null;
        }

        $jugador['estadisticas'] = $this->db->fetch(
            "SELECT * FROM estadisticas_jugador WHERE id_jugador = ?",
            [$id]
        );

        $jugador['goles'] = $this->db->fetchAll(
            "SELECT g.*, p.fecha, p.hora
             FROM goles g
             LEFT JOIN partidos p ON g.id_partido = p.id_partido
             WHERE g.id_jugador = ?
             ORDER BY p.fecha, g.minuto",
            [$id]
        );

        $jugador['tarjetas'] = $this->db->fetchAll(
            "SELECT t.*, p.fecha, p.hora
             FROM tarjetas t
             LEFT JOIN partidos p ON t.id_partido = p.id_partido
             WHERE t.id_jugador = ?
             ORDER BY p.fecha, t.minuto",
            [$id]
        );

        return $jugador;
    }
}
