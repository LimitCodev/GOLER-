<?php

class Pais {
    private $db;
    private $table = 'paises';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY nombre");
    }

    public function getById($id): ?array {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id_pais = ?", [$id]);
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_pais = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_pais = ?', [$id]);
    }

    public function getPorConfederacion(string $confederacion): array {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE confederacion = ? ORDER BY nombre",
            [$confederacion]
        );
    }
}
