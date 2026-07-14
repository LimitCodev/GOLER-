<?php

class Usuario {
    private $db;
    private $table = 'usuarios';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll(
            "SELECT u.*, r.nombre AS rol_nombre
             FROM {$this->table} u
             LEFT JOIN roles r ON u.id_rol = r.id_rol
             ORDER BY u.apellido, u.nombre"
        );
    }

    public function getById($id): ?array {
        return $this->db->fetch(
            "SELECT u.*, r.nombre AS rol_nombre
             FROM {$this->table} u
             LEFT JOIN roles r ON u.id_rol = r.id_rol
             WHERE u.id_usuario = ?",
            [$id]
        );
    }

    public function create(array $data): int {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        return $this->db->update($this->table, $data, 'id_usuario = ?', [$id]);
    }

    public function delete($id): int {
        return $this->db->delete($this->table, 'id_usuario = ?', [$id]);
    }

    public function autenticar(string $email, string $password): ?array {
        $usuario = $this->db->fetch(
            "SELECT u.*, r.nombre AS rol_nombre
             FROM {$this->table} u
             LEFT JOIN roles r ON u.id_rol = r.id_rol
             WHERE u.email = ? AND u.estado = 'activo'",
            [$email]
        );

        if ($usuario && password_verify($password, $usuario['password'])) {
            unset($usuario['password']);
            return $usuario;
        }

        return null;
    }

    public function getPorRol($idRol): array {
        return $this->db->fetchAll(
            "SELECT u.* FROM {$this->table} u
             WHERE u.id_rol = ? AND u.estado = 'activo'
             ORDER BY u.apellido, u.nombre",
            [$idRol]
        );
    }
}
