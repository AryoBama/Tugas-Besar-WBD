<?php

namespace App\Models;

use App\Core\Database;

class User {
    private $pdo;
    private $table = 'users';

    public function __construct(\PDO $pdo = null) {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function create(array $data, ?\PDO $transactionDb = null): ?int {
        try {
            $db = $transactionDb ?? $this->pdo;
            
            $stmt = $db->prepare(
                "INSERT INTO {$this->table} (email, password, role, name, address) 
                 VALUES (:email, :password, :role, :name, :address)"
            );

            $stmt->execute([
                ':email' => $data['email'],
                ':password' => password_hash($data['password'], PASSWORD_BCRYPT),
                ':role' => $data['role'] ?? 'BUYER',
                ':name' => $data['name'],
                ':address' => $data['address'] ?? null
            ]);

            return $db->lastInsertId();
        } catch (\PDOException $e) {
            // Log error here
            throw new \Exception("Gagal membuat user: " . $e->getMessage());
        }
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        return $user ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE user_id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        return $user ?: null;
    }

    public function updateProfile(int $userId, array $data): bool {
        $allowedFields = ['name', 'address'];
        $updates = [];
        $values = [];

        foreach ($data as $field => $value) {
            if (in_array($field, $allowedFields)) {
                $updates[] = "{$field} = ?";
                $values[] = $value;
            }
        }

        if (empty($updates)) {
            return false;
        }

        $values[] = $userId;
        $sql = "UPDATE {$this->table} SET " . implode(', ', $updates) . " WHERE user_id = ?";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($values);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function updatePassword(int $userId, string $newPassword): bool {
        try {
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $sql = "UPDATE {$this->table} SET password = ? WHERE user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$hashedPassword, $userId]);
        } catch (\PDOException $e) {
            error_log("Password update error: " . $e->getMessage());
            return false;
        }
    }

    public function addBalance(int $userId, int $amount): bool {
        try {
            $sql = "UPDATE {$this->table} SET balance = balance + ? WHERE user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$amount, $userId]);
        } catch (\PDOException $e) {
            error_log("Balance update error: " . $e->getMessage());
            return false;
        }
    }

    public function decreaseBalance(int $userId, int $amount): bool {
        try {
            $sql = "UPDATE {$this->table} SET balance = balance - ? WHERE user_id = ? AND balance >= ?";
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([$amount, $userId, $amount]);
            
            // Check if any row was affected (balance was sufficient)
            return $result && $stmt->rowCount() > 0;
        } catch (\PDOException $e) {
            error_log("Decrease balance error: " . $e->getMessage());
            return false;
        }
    }
}
