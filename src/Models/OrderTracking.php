<?php

namespace App\Models;

class OrderTracking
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
        $result = $this->connection->query("SELECT * FROM order_tracking WHERE order_id = $orderId ORDER BY created_at ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($orderId, $status, $note = null)
    {
        $orderId = (int)$orderId;
        $status = $this->connection->real_escape_string($status);
        $note = $note ? "'" . $this->connection->real_escape_string($note) . "'" : 'NULL';
        
        $sql = "INSERT INTO order_tracking (order_id, status, note) VALUES ($orderId, '$status', $note)";
        
        if ($this->connection->query($sql)) {
            return $this->connection->insert_id;
        }
        return false;
    }
}

