<?php

class Partido {
    private $db;
    private $table = 'partidos';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT p.*,
                    eq_l.nombre AS equipo_local_nombre,
                    eq_v.nombre AS equipo_visitante_nombre,
                    es.nombre AS estadio_nombre,
                    g.nombre AS grupo_nombre,
                    f.nombre AS fase_nombre
             FROM {$this->table} p
             LEFT JOIN equipos eq_l ON p.id_equipo_local = eq_l.id_equipo
             LEFT JOIN equipos eq_v ON p.id_equipo_visitante = eq_v.id_equipo
             LEFT JOIN estadios es ON p.id_estadio = es.id_estadio
             LEFT JOIN grupos g ON p.id_grupo = g.id_grupo
             LEFT JOIN fase_eliminatoria f ON p.id_fase = f.id_fase
             ORDER BY p.fecha DESC, p.hora DESC"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT p.*,
                    eq_l.nombre AS equipo_local_nombre, eq_l.abreviatura AS equipo_local_abrev,
                    eq_v.nombre AS equipo_visitante_nombre, eq_v.abreviatura AS equipo_visitante_abrev,
                    es.nombre AS estadio_nombre,
                    g.nombre AS grupo_nombre,
                    f.nombre AS fase_nombre,
                    a.nombre AS arbitro_nombre, a.apellido AS arbitro_apellido
             FROM {$this->table} p
             LEFT JOIN equipos eq_l ON p.id_equipo_local = eq_l.id_equipo
             LEFT JOIN equipos eq_v ON p.id_equipo_visitante = eq_v.id_equipo
             LEFT JOIN estadios es ON p.id_estadio = es.id_estadio
             LEFT JOIN grupos g ON p.id_grupo = g.id_grupo
             LEFT JOIN fase_eliminatoria f ON p.id_fase = f.id_fase
             LEFT JOIN arbitros a ON p.id_arbitro = a.id_arbitro
             WHERE p.id_partido = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_partido = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_partido = ?', [$id]);
    }

    public function getEnVivo(): array {
        return $this->db->fetchAll(
            "SELECT p.*,
                    eq_l.nombre AS equipo_local_nombre,
                    eq_v.nombre AS equipo_visitante_nombre,
                    es.nombre AS estadio_nombre,
                    g.nombre AS grupo_nombre
             FROM {$this->table} p
             LEFT JOIN equipos eq_l ON p.id_equipo_local = eq_l.id_equipo
             LEFT JOIN equipos eq_v ON p.id_equipo_visitante = eq_v.id_equipo
             LEFT JOIN estadios es ON p.id_estadio = es.id_estadio
             LEFT JOIN grupos g ON p.id_grupo = g.id_grupo
             WHERE p.estado = 'en_vivo'
             ORDER BY p.fecha, p.hora"
        );
    }

    public function getPorFase($idFase): array {
        return $this->db->fetchAll(
            "SELECT p.*,
                    eq_l.nombre AS equipo_local_nombre,
                    eq_v.nombre AS equipo_visitante_nombre,
                    es.nombre AS estadio_nombre,
                    f.nombre AS fase_nombre
             FROM {$this->table} p
             LEFT JOIN equipos eq_l ON p.id_equipo_local = eq_l.id_equipo
             LEFT JOIN equipos eq_v ON p.id_equipo_visitante = eq_v.id_equipo
             LEFT JOIN estadios es ON p.id_estadio = es.id_estadio
             LEFT JOIN fase_eliminatoria f ON p.id_fase = f.id_fase
             WHERE p.id_fase = ?
             ORDER BY p.fecha, p.hora",
            [$idFase]
        );
    }

    public function getProximos(): array {
        return $this->db->fetchAll(
            "SELECT p.*,
                    eq_l.nombre AS equipo_local_nombre,
                    eq_v.nombre AS equipo_visitante_nombre,
                    es.nombre AS estadio_nombre,
                    g.nombre AS grupo_nombre
             FROM {$this->table} p
             LEFT JOIN equipos eq_l ON p.id_equipo_local = eq_l.id_equipo
             LEFT JOIN equipos eq_v ON p.id_equipo_visitante = eq_v.id_equipo
             LEFT JOIN estadios es ON p.id_estadio = es.id_estadio
             LEFT JOIN grupos g ON p.id_grupo = g.id_grupo
             WHERE p.estado = 'programado' AND p.fecha >= CURDATE()
             ORDER BY p.fecha ASC, p.hora ASC
             LIMIT 10"
        );
    }

    public function getDetalle($id): ?array {
        $partido = $this->getById($id);
        if (!$partido) {
            return null;
        }

        $partido['goles'] = $this->db->fetchAll(
            "SELECT g.*, j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    e.nombre AS equipo_nombre
             FROM goles g
             LEFT JOIN jugadores j ON g.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON g.id_equipo = e.id_equipo
             WHERE g.id_partido = ?
             ORDER BY g.minuto",
            [$id]
        );

        $partido['tarjetas'] = $this->db->fetchAll(
            "SELECT t.*, j.nombre AS jugador_nombre, j.apellido AS jugador_apellido,
                    e.nombre AS equipo_nombre
             FROM tarjetas t
             LEFT JOIN jugadores j ON t.id_jugador = j.id_jugador
             LEFT JOIN equipos e ON t.id_equipo = e.id_equipo
             WHERE t.id_partido = ?
             ORDER BY t.minuto",
            [$id]
        );

        return $partido;
    }
}
