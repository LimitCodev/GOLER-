<?php

class Entrenador {
    private $db;
    private $table = 'entrenadores';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY apellido, nombre");
    }

    public function getById($id): ?array {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id_entrenador = ?", [$id]);
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_entrenador = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_entrenador = ?', [$id]);
    }
}
