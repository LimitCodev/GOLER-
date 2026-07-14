<?php

class Noticia {
    private $db;
    private $table = 'noticias';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT n.*, u.nombre AS autor_nombre, u.apellido AS autor_apellido
             FROM {$this->table} n
             LEFT JOIN usuarios u ON n.id_usuario = u.id_usuario
             ORDER BY n.created_at DESC"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT n.*, u.nombre AS autor_nombre, u.apellido AS autor_apellido
             FROM {$this->table} n
             LEFT JOIN usuarios u ON n.id_usuario = u.id_usuario
             WHERE n.id_noticia = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        return $this->db->update($this->table, $data, 'id_noticia = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_noticia = ?', [$id]);
    }

    public function getRecientes(int $limit = 10): array {
        return $this->db->fetchAll(
            "SELECT n.*, u.nombre AS autor_nombre, u.apellido AS autor_apellido
             FROM {$this->table} n
             LEFT JOIN usuarios u ON n.id_usuario = u.id_usuario
             WHERE n.estado = 'publicada'
             ORDER BY n.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getDetallada($id): ?array {
        $noticia = $this->getById($id);
        if (!$noticia) {
            return null;
        }

        $noticia['multimedia'] = $this->db->fetchAll(
            "SELECT * FROM multimedia WHERE id_noticia = ? ORDER BY orden",
            [$id]
        );

        $noticia['comentarios'] = $this->db->fetchAll(
            "SELECT c.*, u.nombre AS autor_nombre, u.apellido AS autor_apellido
             FROM comentarios c
             LEFT JOIN usuarios u ON c.id_usuario = u.id_usuario
             WHERE c.id_noticia = ? AND c.estado = 'aprobado'
             ORDER BY c.created_at DESC",
            [$id]
        );

        return $noticia;
    }
}
