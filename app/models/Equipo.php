<?php

class Equipo {
    private $db;
    private $table = 'equipos';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT e.*, p.nombre AS pais_nombre, p.confederacion,
                    en.nombre AS entrenador_nombre, en.apellido AS entrenador_apellido,
                    g.nombre AS grupo_nombre
             FROM {$this->table} e
             LEFT JOIN paises p ON e.id_pais = p.id_pais
             LEFT JOIN entrenadores en ON e.id_entrenador = en.id_entrenador
             LEFT JOIN grupos g ON e.id_grupo = g.id_grupo
             ORDER BY p.nombre"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT e.*, p.nombre AS pais_nombre, p.confederacion,
                    en.nombre AS entrenador_nombre, en.apellido AS entrenador_apellido,
                    g.nombre AS grupo_nombre
             FROM {$this->table} e
             LEFT JOIN paises p ON e.id_pais = p.id_pais
             LEFT JOIN entrenadores en ON e.id_entrenador = en.id_entrenador
             LEFT JOIN grupos g ON e.id_grupo = g.id_grupo
             WHERE e.id_equipo = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_equipo = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_equipo = ?', [$id]);
    }

    public function getPorGrupo(string $grupo): array {
        return $this->db->fetchAll(
            "SELECT e.*, p.nombre AS pais_nombre, p.confederacion
             FROM {$this->table} e
             LEFT JOIN paises p ON e.id_pais = p.id_pais
             WHERE e.id_grupo = ?
             ORDER BY p.nombre",
            [$grupo]
        );
    }

    public function getDetallado($id): ?array {
        $equipo = $this->getById($id);
        if (!$equipo) {
            return null;
        }

        $equipo['jugadores'] = $this->db->fetchAll(
            "SELECT * FROM jugadores WHERE id_equipo = ? ORDER BY dorsal",
            [$id]
        );

        $equipo['estadisticas'] = $this->db->fetch(
            "SELECT * FROM estadisticas_equipo WHERE id_equipo = ?",
            [$id]
        );

        return $equipo;
    }
}
