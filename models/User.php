<?php

/**
 * User Model
 * 
 * Handles all database operations related to users
 */

class User
{
    private $db;

    public function __construct($database)
    {
        $this->db = $database;
    }

    /**
     * Get all users from database
     * 
     * @return array List of users
     * @throws Exception if query fails
     */
    public function getAllUsers()
    {
        try {
            $query = "SELECT id, name, email, role, status FROM users ORDER BY id ASC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();

            $users = $stmt->fetchAll();

            // Return empty array if no users found
            return $users ? $users : [];
        } catch (PDOException $e) {
            throw new Exception("Error fetching users: " . $e->getMessage());
        }
    }

    /**
     * Get users by status
     * 
     * @param string $status User status (active, inactive, pending)
     * @return array List of users with given status
     */
    public function getUsersByStatus($status)
    {
        try {
            $query = "SELECT id, name, email, role, status FROM users WHERE status = :status ORDER BY id ASC";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            $stmt->execute();

            $users = $stmt->fetchAll();
            return $users ? $users : [];
        } catch (PDOException $e) {
            throw new Exception("Error fetching users by status: " . $e->getMessage());
        }
    }

    /**
     * Create a new user
     * 
     * @param array $data User data (name, email, role, status)
     * @return array Created user data with ID
     * @throws Exception if creation fails
     */
    public function createUser($data)
    {
        try {
            // Validate required fields
            if (empty($data['name']) || empty($data['email'])) {
                throw new Exception("Name and email are required fields");
            }

            // Check if email already exists
            $checkQuery = "SELECT id FROM users WHERE email = :email";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(':email', $data['email'], PDO::PARAM_STR);
            $checkStmt->execute();

            if ($checkStmt->fetch()) {
                throw new Exception("Email already exists");
            }

            // Set defaults
            $role = isset($data['role']) ? $data['role'] : 'user';
            $status = isset($data['status']) ? $data['status'] : 'active';

            // Validate role and status
            if (!in_array($role, ['admin', 'user', 'moderator'])) {
                $role = 'user';
            }
            if (!in_array($status, ['active', 'inactive', 'pending'])) {
                $status = 'active';
            }

            // Insert user
            $query = "INSERT INTO users (name, email, role, status) VALUES (:name, :email, :role, :status)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':name', $data['name'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $data['email'], PDO::PARAM_STR);
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);

            $stmt->execute();

            // Get the created user ID
            $userId = $this->db->lastInsertId();

            // Return created user data
            return [
                'id' => $userId,
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $role,
                'status' => $status
            ];
        } catch (PDOException $e) {
            throw new Exception("Error creating user: " . $e->getMessage());
        }
    }

    /**
     * Delete a user by ID
     * 
     * @param int $userId User ID to delete
     * @return bool True if deleted successfully
     * @throws Exception if deletion fails
     */
    public function deleteUser($userId)
    {
        try {
            // Check if user exists
            $checkQuery = "SELECT id FROM users WHERE id = :id";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $checkStmt->execute();

            if (!$checkStmt->fetch()) {
                throw new Exception("User not found");
            }

            // Delete user
            $query = "DELETE FROM users WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->execute();

            return true;
        } catch (PDOException $e) {
            throw new Exception("Error deleting user: " . $e->getMessage());
        }
    }

    /**
     * Get user by ID
     * 
     * @param int $userId User ID
     * @return array|null User data or null if not found
     */
    public function getUserById($userId)
    {
        try {
            $query = "SELECT id, name, email, role, status FROM users WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
            $stmt->execute();

            $user = $stmt->fetch();
            return $user ? $user : null;
        } catch (PDOException $e) {
            throw new Exception("Error fetching user: " . $e->getMessage());
        }
    }
}
