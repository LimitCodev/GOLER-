<?php

class FaseEliminatoria {
    private $db;
    private $table = 'fase_eliminatoria';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY orden_fase, nombre");
    }

    public function getById($id): ?array {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id_fase = ?", [$id]);
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_fase = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_fase = ?', [$id]);
    }
}
