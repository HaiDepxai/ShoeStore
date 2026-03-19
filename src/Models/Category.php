<?php

namespace App\Models;

class Category
{
    private $connection;

    public function __construct()
    {
        $host = DB_HOST;
        $username = DB_USER;
        $password = DB_PASSWORD;
        $database = DB_NAME;

        $this->connection = new \mysqli($host, $username, $password, $database);

        if ($this->connection->connect_error) {
            die('Connection failed: ' . $this->connection->connect_error);
        }
    }

    public function getAll()
    {
        $result = $this->connection->query("SELECT * FROM categories ORDER BY name ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $id = (int)$id;
        $result = $this->connection->query("SELECT * FROM categories WHERE id = $id LIMIT 1");
        return $result->fetch_assoc();
    }

    public function getBySlug($slug)
    {
        $slug = $this->connection->real_escape_string($slug);
        $result = $this->connection->query("SELECT * FROM categories WHERE slug = '$slug' LIMIT 1");
        return $result->fetch_assoc();
    }

    public function create($name, $slug)
    {
        $name = $this->connection->real_escape_string($name);
        $slug = $this->connection->real_escape_string($slug);
        
        $sql = "INSERT INTO categories (name, slug) VALUES ('$name', '$slug')";
        if ($this->connection->query($sql)) {
            return $this->connection->insert_id;
        }
        return false;
    }

    public function update($id, $name, $slug)
    {
        $id = (int)$id;
        $name = $this->connection->real_escape_string($name);
        $slug = $this->connection->real_escape_string($slug);
        
        $sql = "UPDATE categories SET name = '$name', slug = '$slug' WHERE id = $id";
        return $this->connection->query($sql);
    }

    public function delete($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM categories WHERE id = $id";
        return $this->connection->query($sql);
    }
}

