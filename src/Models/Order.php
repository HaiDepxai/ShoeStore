<?php

namespace App\Models;

class Order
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

    public function getAll($userId = null, $status = null)
    {
        $where = [];
        
        if ($userId) {
            $where[] = "o.user_id = " . (int)$userId;
        }
        
        if ($status) {
            $status = $this->connection->real_escape_string($status);
            $where[] = "o.status = '$status'";
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                $whereClause
                ORDER BY o.created_at DESC";
        
        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $id = (int)$id;
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE o.id = $id LIMIT 1";
        $result = $this->connection->query($sql);
        return $result->fetch_assoc();
    }

    public function create($data)
    {
        $userId = (int)$data['user_id'];
        $fullname = $this->connection->real_escape_string($data['fullname']);
        $phone = $this->connection->real_escape_string($data['phone']);
        $address = $this->connection->real_escape_string($data['address']);
        $note = isset($data['note']) ? "'" . $this->connection->real_escape_string($data['note']) . "'" : 'NULL';
        $totalAmount = (float)$data['total_amount'];
        
        $sql = "INSERT INTO orders (user_id, fullname, phone, address, note, total_amount) 
                VALUES ($userId, '$fullname', '$phone', '$address', $note, $totalAmount)";
        
        if ($this->connection->query($sql)) {
            return $this->connection->insert_id;
        }
        return false;
    }

    public function update($id, $data)
    {
        $id = (int)$id;
        $updates = [];
        
        if (isset($data['status'])) {
            $updates[] = "status = '" . $this->connection->real_escape_string($data['status']) . "'";
        }
        if (isset($data['payment_status'])) {
            $updates[] = "payment_status = '" . $this->connection->real_escape_string($data['payment_status']) . "'";
        }
        if (isset($data['payment_note'])) {
            $updates[] = "payment_note = '" . $this->connection->real_escape_string($data['payment_note']) . "'";
        }
        if (isset($data['total_amount'])) {
            $updates[] = "total_amount = " . (float)$data['total_amount'];
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $sql = "UPDATE orders SET " . implode(', ', $updates) . " WHERE id = $id";
        return $this->connection->query($sql);
    }

    public function getRevenueStats($startDate = null, $endDate = null)
    {
        $where = "WHERE status = 'done'";
        
        if ($startDate) {
            $startDate = $this->connection->real_escape_string($startDate);
            $where .= " AND created_at >= '$startDate'";
        }
        
        if ($endDate) {
            $endDate = $this->connection->real_escape_string($endDate);
            $where .= " AND created_at <= '$endDate 23:59:59'";
        }
        
        $sql = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(total_amount) as total_revenue,
                    DATE(created_at) as order_date
                FROM orders 
                $where
                GROUP BY DATE(created_at)
                ORDER BY order_date DESC";
        
        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getStatusStats()
    {
        $sql = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
        $result = $this->connection->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

