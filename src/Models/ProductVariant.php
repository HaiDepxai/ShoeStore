<?php

namespace App\Models;

class ProductVariant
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
        $result = $this->connection->query("SELECT * FROM product_variants WHERE product_id = $productId ORDER BY size ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByProductIdAndSize($productId, $size)
    {
        $productId = (int)$productId;
        $size = $this->connection->real_escape_string($size);
        $result = $this->connection->query("SELECT * FROM product_variants WHERE product_id = $productId AND size = '$size' LIMIT 1");
        return $result->fetch_assoc();
    }

    public function create($productId, $size, $stock)
    {
        $productId = (int)$productId;
        $size = $this->connection->real_escape_string($size);
        $stock = (int)$stock;
        
        $sql = "INSERT INTO product_variants (product_id, size, stock) VALUES ($productId, '$size', $stock)";
        if ($this->connection->query($sql)) {
            return $this->connection->insert_id;
        }
        return false;
    }

    public function update($id, $stock)
    {
        $id = (int)$id;
        $stock = (int)$stock;
        $sql = "UPDATE product_variants SET stock = $stock WHERE id = $id";
        return $this->connection->query($sql);
    }

    public function updateStock($productId, $size, $stock)
    {
        $productId = (int)$productId;
        $size = $this->connection->real_escape_string($size);
        $stock = (int)$stock;
        $sql = "UPDATE product_variants SET stock = $stock WHERE product_id = $productId AND size = '$size'";
        return $this->connection->query($sql);
    }

    public function decreaseStock($productId, $size, $quantity)
    {
        $productId = (int)$productId;
        $size = $this->connection->real_escape_string($size);
        $quantity = (int)$quantity;
        $sql = "UPDATE product_variants SET stock = stock - $quantity WHERE product_id = $productId AND size = '$size' AND stock >= $quantity";
        return $this->connection->query($sql);
    }

    public function delete($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM product_variants WHERE id = $id";
        return $this->connection->query($sql);
    }

    public function deleteByProductId($productId)
    {
        $productId = (int)$productId;
        $sql = "DELETE FROM product_variants WHERE product_id = $productId";
        return $this->connection->query($sql);
    }
}

