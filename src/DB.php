<?php

namespace App;

use PDO;
use PDOException;
use RuntimeException;

class DB
{
    private PDO $conn;

    public function __construct()
    {
        try {
            $this->conn = new PDO("sqlite:" . __DIR__ . '/../db.sqlite');
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            throw new RuntimeException("Database connection failed.", 0, $e);
        }
    }

    private function identifier(string $name): string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $name)) {
            throw new RuntimeException('Invalid database identifier.');
        }
        return '"' . $name . '"';
    }

    public function all($table, $class)
    {
        $statement = $this->conn->query('SELECT * FROM ' . $this->identifier($table));
        $statement->setFetchMode(PDO::FETCH_CLASS, $class);
        return $statement->fetchAll();
    }

    public function insert($table, $fields)
    {
        $columns = array_map(fn($name) => $this->identifier($name), array_keys($fields));
        $placeholders = array_fill(0, count($fields), '?');
        $sql = 'INSERT INTO ' . $this->identifier($table)
            . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $statement = $this->conn->prepare($sql);
        $statement->execute(array_values($fields));
    }

    public function find($table, $class, $id)
    {
        $sql = 'SELECT * FROM ' . $this->identifier($table) . ' WHERE id = ?';
        $statement = $this->conn->prepare($sql);
        $statement->execute([(int)$id]);
        $statement->setFetchMode(PDO::FETCH_CLASS, $class);
        return $statement->fetch();
    }

    public function where($table, $class, $fieldName, $value)
    {
        $sql = 'SELECT * FROM ' . $this->identifier($table)
            . ' WHERE ' . $this->identifier($fieldName) . ' = ?';
        $statement = $this->conn->prepare($sql);
        $statement->execute([$value]);
        $statement->setFetchMode(PDO::FETCH_CLASS, $class);
        return $statement->fetchAll();
    }

    public function update($table, $fields, $id)
    {
        $assignments = [];
        foreach (array_keys($fields) as $name) {
            $assignments[] = $this->identifier($name) . ' = ?';
        }
        $sql = 'UPDATE ' . $this->identifier($table)
            . ' SET ' . implode(', ', $assignments) . ' WHERE id = ?';
        $statement = $this->conn->prepare($sql);
        $statement->execute([...array_values($fields), (int)$id]);
    }

    public function delete($table, $id)
    {
        $statement = $this->conn->prepare('DELETE FROM ' . $this->identifier($table) . ' WHERE id = ?');
        $statement->execute([(int)$id]);
    }
}
