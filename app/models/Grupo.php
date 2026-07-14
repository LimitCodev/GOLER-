<?php

class Grupo {
    private $db;
    private $table = 'grupos';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY nombre");
    }

    public function getById($id): ?array {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id_grupo = ?", [$id]);
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_grupo = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_grupo = ?', [$id]);
    }

    public function getConEquipos(): array {
        $grupos = $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY nombre");

        foreach ($grupos as &$grupo) {
            $grupo['equipos'] = $this->db->fetchAll(
                "SELECT e.*, p.nombre AS pais_nombre, p.confederacion
                 FROM equipos e
                 LEFT JOIN paises p ON e.id_pais = p.id_pais
                 WHERE e.id_grupo = ?
                 ORDER BY p.nombre",
                [$grupo['id_grupo']]
            );
        }

        return $grupos;
    }
}
