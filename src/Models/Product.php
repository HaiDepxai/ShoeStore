<?php

namespace App\Models;

class Product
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

    public function getAll($categoryId = null, $search = null, $activeOnly = false, $limit = null)
    {
        $where = [];
        
        if ($activeOnly) {
            $where[] = "p.is_active = 1";
        }
        
        if ($categoryId) {
            $categoryId = (int)$categoryId;
            $where[] = "p.category_id = $categoryId";
        }
        
        if ($search) {
            $search = $this->connection->real_escape_string($search);
            $where[] = "(p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        $limitClause = '';
        if ($limit !== null) {
            $limit = (int)$limit;
            if ($limit > 0) {
                $limitClause = "LIMIT $limit";
            }
        }

        $sql = "SELECT p.*, c.name as category_name,
                       (
                           SELECT pi.image_path
                           FROM product_images pi
                           WHERE pi.product_id = p.id
                             AND pi.image_type = 'overview'
                           ORDER BY pi.id DESC
                           LIMIT 1
                       ) as overview_image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                $whereClause
                ORDER BY p.created_at DESC
                $limitClause";
        
        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $id = (int)$id;
        $sql = "SELECT p.*, c.name as category_name,
                       (
                           SELECT pi.image_path
                           FROM product_images pi
                           WHERE pi.product_id = p.id
                             AND pi.image_type = 'overview'
                           ORDER BY pi.id DESC
                           LIMIT 1
                       ) as overview_image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.id = $id
                LIMIT 1";
        $result = $this->connection->query($sql);
        return $result->fetch_assoc();
    }

    public function getBySlug($slug)
    {
        $slug = $this->connection->real_escape_string($slug);
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.slug = '$slug' LIMIT 1";
        $result = $this->connection->query($sql);
        return $result->fetch_assoc();
    }

    public function create($data)
    {
        $categoryId = (int)$data['category_id'];
        $name = $this->connection->real_escape_string($data['name']);
        $slug = $this->connection->real_escape_string($data['slug']);
        $price = (float)$data['price'];
        $description = $this->connection->real_escape_string($data['description'] ?? '');
        $isActive = isset($data['is_active']) ? (int)$data['is_active'] : 1;
        
        $sql = "INSERT INTO products (category_id, name, slug, price, description, is_active) 
                VALUES ($categoryId, '$name', '$slug', $price, '$description', $isActive)";
        
        if ($this->connection->query($sql)) {
            return $this->connection->insert_id;
        }
        return false;
    }

    public function update($id, $data)
    {
        $id = (int)$id;
        $updates = [];
        
        if (isset($data['category_id'])) {
            $updates[] = "category_id = " . (int)$data['category_id'];
        }
        if (isset($data['name'])) {
            $updates[] = "name = '" . $this->connection->real_escape_string($data['name']) . "'";
        }
        if (isset($data['slug'])) {
            $updates[] = "slug = '" . $this->connection->real_escape_string($data['slug']) . "'";
        }
        if (isset($data['price'])) {
            $updates[] = "price = " . (float)$data['price'];
        }
        if (isset($data['description'])) {
            $updates[] = "description = '" . $this->connection->real_escape_string($data['description']) . "'";
        }
        if (isset($data['is_active'])) {
            $updates[] = "is_active = " . (int)$data['is_active'];
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $sql = "UPDATE products SET " . implode(', ', $updates) . " WHERE id = $id";
        return $this->connection->query($sql);
    }

    public function delete($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM products WHERE id = $id";
        return $this->connection->query($sql);
    }
}

