<?php

namespace App\Models;

class User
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

    public function getUserByEmail($email)
    {
        $email = $this->connection->real_escape_string($email);
        $result = $this->connection->query("SELECT * FROM users WHERE email = '$email' LIMIT 1");
        return $result->fetch_assoc();
    }

    public function isEmailTaken($email, $excludeUserId = null)
    {
        $email = $this->connection->real_escape_string($email);
        $where = "email = '$email'";
        if ($excludeUserId !== null) {
            $excludeUserId = (int)$excludeUserId;
            $where .= " AND id != $excludeUserId";
        }
        $result = $this->connection->query("SELECT id FROM users WHERE $where LIMIT 1");
        return $result && $result->num_rows > 0;
    }

    public function getUserById($userId)
    {
        $userId = (int)$userId;
        $result = $this->connection->query("SELECT * FROM users WHERE id = $userId LIMIT 1");
        return $result->fetch_assoc();
    }

    public function getUserByGoogleId($googleId)
    {
        $googleId = $this->connection->real_escape_string($googleId);
        $result = $this->connection->query("SELECT * FROM users WHERE google_id = '$googleId' LIMIT 1");
        return $result->fetch_assoc();
    }

    public function createUser($name, $email, $password = null, $googleId = null, $role = 'user')
    {
        // Auto-fix: Check if password column exists, if not add it
        $this->ensurePasswordColumnExists();
        
        $name = $this->connection->real_escape_string($name);
        $email = $this->connection->real_escape_string($email);
        $role = $this->connection->real_escape_string($role);
        
        $passwordHash = $password ? password_hash($password, PASSWORD_DEFAULT) : null;
        $passwordValue = $passwordHash ? "'$passwordHash'" : 'NULL';
        
        $googleIdValue = $googleId ? "'" . $this->connection->real_escape_string($googleId) . "'" : 'NULL';

        $sql = "INSERT INTO users (name, email, password, google_id, role) 
                VALUES ('$name', '$email', $passwordValue, $googleIdValue, '$role')";
        
        if ($this->connection->query($sql)) {
            return $this->connection->insert_id;
        }
        return false;
    }
    
    private function ensurePasswordColumnExists()
    {
        // Check if password column exists
        $result = $this->connection->query("SHOW COLUMNS FROM users LIKE 'password'");
        if ($result->num_rows == 0) {
            // Column doesn't exist, add it
            $this->connection->query("ALTER TABLE users ADD COLUMN password VARCHAR(255) NULL AFTER email");
        }
    }

    public function verifyPassword($email, $password)
    {
        $user = $this->getUserByEmail($email);
        if ($user && $user['password'] && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function updateUser($userId, $data)
    {
        $userId = (int)$userId;
        $updates = [];
        
        if (isset($data['name'])) {
            $updates[] = "name = '" . $this->connection->real_escape_string($data['name']) . "'";
        }
        if (isset($data['email'])) {
            $updates[] = "email = '" . $this->connection->real_escape_string($data['email']) . "'";
        }
        if (isset($data['password'])) {
            $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
            $updates[] = "password = '" . $this->connection->real_escape_string($passwordHash) . "'";
        }
        if (isset($data['status'])) {
            $updates[] = "status = " . (int)$data['status'];
        }

        if (empty($updates)) {
            return false;
        }

        $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = $userId";
        return $this->connection->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->connection->query("SELECT id, name, email, role, status, created_at FROM users ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
