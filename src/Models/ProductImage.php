<?php

namespace App\Models;

class ProductImage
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

    public function getByProductId($productId)
    {
        $productId = (int)$productId;
        $result = $this->connection->query("SELECT * FROM product_images WHERE product_id = $productId ORDER BY image_type ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByProductIdAndType($productId, $imageType)
    {
        $productId = (int)$productId;
        $imageType = $this->connection->real_escape_string($imageType);
        $result = $this->connection->query("SELECT * FROM product_images WHERE product_id = $productId AND image_type = '$imageType' LIMIT 1");
        return $result->fetch_assoc();
    }

    public function create($productId, $imagePath, $imageType)
    {
        $productId = (int)$productId;
        $imagePath = $this->connection->real_escape_string($imagePath);
        $imageType = $this->connection->real_escape_string($imageType);
        
        // Check if image type already exists for this product
        $existing = $this->getByProductIdAndType($productId, $imageType);
        if ($existing) {
            // Update existing
            $sql = "UPDATE product_images SET image_path = '$imagePath' WHERE id = " . $existing['id'];
        } else {
            // Create new
            $sql = "INSERT INTO product_images (product_id, image_path, image_type) VALUES ($productId, '$imagePath', '$imageType')";
        }
        
        if ($this->connection->query($sql)) {
            return $existing ? $existing['id'] : $this->connection->insert_id;
        }
        return false;
    }

    public function delete($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM product_images WHERE id = $id";
        return $this->connection->query($sql);
    }

    public function deleteByProductId($productId)
    {
        $productId = (int)$productId;
        $sql = "DELETE FROM product_images WHERE product_id = $productId";
        return $this->connection->query($sql);
    }
}

