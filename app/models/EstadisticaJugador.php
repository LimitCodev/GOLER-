<?php

class EstadisticaJugador {
    private $db;
    private $table = 'estadisticas_jugador';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT ej.*,
                    j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    e.nombre AS equipo_nombre
             FROM {$this->table} ej
             LEFT JOIN jugadores j ON ej.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON ej.id_equipo = e.id_equipo
             ORDER BY ej.goles DESC"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT ej.*,
                    j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    e.nombre AS equipo_nombre
             FROM {$this->table} ej
             LEFT JOIN jugadores j ON ej.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON ej.id_equipo = e.id_equipo
             WHERE ej.id_estadistica = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_estadistica = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_estadistica = ?', [$id]);
    }

    public function getRankingGoleadores(int $limit = 20): array {
        return $this->db->fetchAll(
            "SELECT ej.*,
                    j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    j.posicion, j.dorsal,
                    e.nombre AS equipo_nombre, e.abreviatura AS equipo_abrev,
                    p.nombre AS pais_nombre
             FROM {$this->table} ej
             LEFT JOIN jugadores j ON ej.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON ej.id_equipo = e.id_equipo
             LEFT JOIN paises p ON e.id_pais = p.id_pais
             WHERE ej.goles > 0
             ORDER BY ej.goles DESC, ej.asistencias DESC
             LIMIT " . (int)$limit
        );
    }
}
