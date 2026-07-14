<?php

class Estadio {
    private $db;
    private $table = 'estadios';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY nombre");
    }

    public function getById($id): ?array {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id_estadio = ?", [$id]);
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_estadio = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_estadio = ?', [$id]);
    }

    public function getTodos(): array {
        return $this->db->fetchAll(
            "SELECT e.*, s.nombre AS sede_nombre, s.pais_nombre
             FROM {$this->table} e
             LEFT JOIN sedes s ON e.id_sede = s.id_sede
             ORDER BY e.nombre"
        );
    }
}
