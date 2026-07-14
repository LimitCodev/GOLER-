<?php
/**
 * Conexión a base de datos mediante PDO (Singleton)
 */
class Database {
    private static ?Database $instance = null;
    private ?PDO $connection = null;
    private bool $connected = false;

    private function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $this->connected = true;
        } catch (PDOException $e) {
            $this->connected = false;
            if (DEBUG_MODE) {
                error_log('GOLERO: Sin conexión a BD — modo demo activo');
            }
        }
    }

    public function isConnected(): bool {
        return $this->connected;
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->connection;
    }

    // Prevenir clonación
    private function __clone() {}

    public function query($sql, $params = []) {
        if (!$this->connected) return new FakeStatement();
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetch($sql, $params = []) {
        if (!$this->connected) return null;
        return $this->query($sql, $params)->fetch();
    }

    public function fetchAll($sql, $params = []) {
        if (!$this->connected) return [];
        return $this->query($sql, $params)->fetchAll();
    }

    public function insert($table, $data) {
        if (!$this->connected) return 0;
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, array_values($data));
        return $this->connection->lastInsertId();
    }

    public function update($table, $data, $where, $whereParams = []) {
        if (!$this->connected) return 0;
        $set = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $sql = "UPDATE {$table} SET {$set} WHERE {$where}";
        $params = array_merge(array_values($data), $whereParams);
        return $this->query($sql, $params)->rowCount();
    }

    public function delete($table, $where, $params = []) {
        if (!$this->connected) return 0;
        $sql = "DELETE FROM {$table} WHERE {$where}";
        return $this->query($sql, $params)->rowCount();
    }

    public function count($table, $where = '1=1', $params = []) {
        if (!$this->connected) return 0;
        $sql = "SELECT COUNT(*) as total FROM {$table} WHERE {$where}";
        return $this->fetch($sql, $params)['total'] ?? 0;
    }
}

/**
 * Statement falso cuando no hay conexión a BD
 * Permite que el frontend funcione en modo demo
 */
class FakeStatement {
    public function fetch() { return null; }
    public function fetchAll() { return []; }
    public function rowCount() { return 0; }
    public function execute() { return true; }
}
