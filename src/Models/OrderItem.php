<?php

namespace App\Models;

class OrderItem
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

    public function getByOrderId($orderId)
    {
        $orderId = (int)$orderId;
        $sql = "SELECT oi.*, p.name as product_name, p.slug as product_slug 
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = $orderId";
        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data)
    {
        $orderId = (int)$data['order_id'];
        $productId = (int)$data['product_id'];
        $size = $this->connection->real_escape_string($data['size']);
        $price = (float)$data['price'];
        $qty = (int)$data['qty'];
        $lineTotal = (float)$data['line_total'];
        
        $sql = "INSERT INTO order_items (order_id, product_id, size, price, qty, line_total) 
                VALUES ($orderId, $productId, '$size', $price, $qty, $lineTotal)";
        
        if ($this->connection->query($sql)) {
            return $this->connection->insert_id;
        }
        return false;
    }

    public function getTopProducts($limit = 10)
    {
        $limit = (int)$limit;
        $sql = "SELECT 
                    oi.product_id,
                    p.name as product_name,
                    SUM(oi.qty) as total_sold,
                    SUM(oi.line_total) as total_revenue
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                LEFT JOIN orders o ON oi.order_id = o.id
                WHERE o.status = 'done'
                GROUP BY oi.product_id, p.name
                ORDER BY total_sold DESC
                LIMIT $limit";
        
        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

