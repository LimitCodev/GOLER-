<?php

class EstadisticaEquipo {
    private $db;
    private $table = 'estadisticas_equipo';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT ee.*,
                    e.nombre AS equipo_nombre,
                    g.nombre AS grupo_nombre
             FROM {$this->table} ee
             LEFT JOIN equipos e ON ee.id_equipo = e.id_equipo
             LEFT JOIN grupos g ON e.id_grupo = g.id_grupo
             ORDER BY ee.puntos DESC, ee.diferencia_goles DESC"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT ee.*,
                    e.nombre AS equipo_nombre,
                    g.nombre AS grupo_nombre
             FROM {$this->table} ee
             LEFT JOIN equipos e ON ee.id_equipo = e.id_equipo
             LEFT JOIN grupos g ON e.id_grupo = g.id_grupo
             WHERE ee.id_estadistica = ?",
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

    public function getTablaPosiciones($grupoId): array {
        return $this->db->fetchAll(
            "SELECT ee.*,
                    e.nombre AS equipo_nombre, e.abreviatura AS equipo_abrev,
                    p.nombre AS pais_nombre, p.bandera_url
             FROM {$this->table} ee
             LEFT JOIN equipos e ON ee.id_equipo = e.id_equipo
             LEFT JOIN paises p ON e.id_pais = p.id_pais
             WHERE e.id_grupo = ?
             ORDER BY ee.puntos DESC, ee.diferencia_goles DESC, ee.goles_favor DESC",
            [$grupoId]
        );
    }
}
