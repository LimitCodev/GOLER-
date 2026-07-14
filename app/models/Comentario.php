<?php

class Comentario {
    private $db;
    private $table = 'comentarios';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT c.*,
                    u.nombre AS autor_nombre, u.apellido AS autor_apellido
             FROM {$this->table} c
             LEFT JOIN usuarios u ON c.id_usuario = u.id_usuario
             ORDER BY c.created_at DESC"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT c.*,
                    u.nombre AS autor_nombre, u.apellido AS autor_apellido
             FROM {$this->table} c
             LEFT JOIN usuarios u ON c.id_usuario = u.id_usuario
             WHERE c.id_comentario = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_comentario = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_comentario = ?', [$id]);
    }
}
