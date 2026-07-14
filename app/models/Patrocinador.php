<?php

class Patrocinador {
    private $db;
    private $table = 'patrocinadores';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY nombre");
    }

    public function getById($id): ?array {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id_patrocinador = ?", [$id]);
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_patrocinador = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_patrocinador = ?', [$id]);
    }
}
