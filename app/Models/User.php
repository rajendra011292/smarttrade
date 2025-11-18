<?php
namespace App\Models;

use App\Database\Connection;
use PDO;

class User {
    protected $pdo;
    protected $table = 'users';
    
    public function __construct() {
        $this->pdo = Connection::getInstance();
    }
    
    /**
     * Create a new user
     */
    public function create($email, $password, $name) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            $stmt = $this->pdo->prepare(
                "INSERT INTO {$this->table} (email, password, name, created_at, updated_at) 
                 VALUES (?, ?, ?, NOW(), NOW())"
            );
            
            return $stmt->execute([$email, $hashedPassword, $name]);
        } catch (\Exception $e) {
            error_log("Error creating user: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE email = ? AND deleted_at IS NULL");
            $stmt->execute([$email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error finding user by email: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Find user by ID
     */
    public function findById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ? AND deleted_at IS NULL");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error finding user by ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Update user password
     */
    public function updatePassword($email, $hashedPassword) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} 
                 SET password = ?, updated_at = NOW() 
                 WHERE email = ? AND deleted_at IS NULL"
            );
            
            return $stmt->execute([$hashedPassword, $email]);
        } catch (\Exception $e) {
            error_log("Error updating password: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($id, $data) {
        try {
            $updates = [];
            $values = [];
            
            if (isset($data['name'])) {
                $updates[] = "name = ?";
                $values[] = $data['name'];
            }
            
            if (isset($data['email'])) {
                $updates[] = "email = ?";
                $values[] = $data['email'];
            }
            
            if (isset($data['theme'])) {
                $updates[] = "theme = ?";
                $values[] = $data['theme'];
            }
            
            if (empty($updates)) {
                return false;
            }
            
            $updates[] = "updated_at = NOW()";
            $values[] = $id;
            
            $query = "UPDATE {$this->table} SET " . implode(", ", $updates) . " WHERE id = ? AND deleted_at IS NULL";
            
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute($values);
        } catch (\Exception $e) {
            error_log("Error updating profile: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update last login timestamp
     */
    public function updateLastLogin($id) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} 
                 SET last_login = NOW(), updated_at = NOW() 
                 WHERE id = ? AND deleted_at IS NULL"
            );
            
            return $stmt->execute([$id]);
        } catch (\Exception $e) {
            error_log("Error updating last login: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mark email as verified
     */
    public function markEmailAsVerified($email) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} 
                 SET email_verified_at = NOW(), updated_at = NOW() 
                 WHERE email = ? AND deleted_at IS NULL"
            );
            
            return $stmt->execute([$email]);
        } catch (\Exception $e) {
            error_log("Error verifying email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if email is verified
     */
    public function isEmailVerified($id) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT email_verified_at FROM {$this->table} 
                 WHERE id = ? AND deleted_at IS NULL"
            );
            
            $stmt->execute([$id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result && !is_null($result['email_verified_at']);
        } catch (\Exception $e) {
            error_log("Error checking email verification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null) {
        try {
            if ($excludeId) {
                $stmt = $this->pdo->prepare(
                    "SELECT id FROM {$this->table} 
                     WHERE email = ? AND id != ? AND deleted_at IS NULL"
                );
                $stmt->execute([$email, $excludeId]);
            } else {
                $stmt = $this->pdo->prepare(
                    "SELECT id FROM {$this->table} 
                     WHERE email = ? AND deleted_at IS NULL"
                );
                $stmt->execute([$email]);
            }
            
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
        } catch (\Exception $e) {
            error_log("Error checking if email exists: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Soft delete user
     */
    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} 
                 SET deleted_at = NOW(), updated_at = NOW() 
                 WHERE id = ?"
            );
            
            return $stmt->execute([$id]);
        } catch (\Exception $e) {
            error_log("Error deleting user: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Permanently delete user (hard delete)
     */
    public function hardDelete($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (\Exception $e) {
            error_log("Error hard deleting user: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all users (excluding deleted)
     */
    public function all($limit = null, $offset = 0) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL ORDER BY created_at DESC";
            
            if ($limit) {
                $query .= " LIMIT ? OFFSET ?";
                $stmt = $this->pdo->prepare($query);
                $stmt->execute([$limit, $offset]);
            } else {
                $stmt = $this->pdo->query($query);
            }
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error fetching all users: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Count total users
     */
    public function count() {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM {$this->table} WHERE deleted_at IS NULL");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] ?? 0;
        } catch (\Exception $e) {
            error_log("Error counting users: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Search users by name or email
     */
    public function search($query, $limit = 10) {
        try {
            $searchTerm = "%{$query}%";
            
            $stmt = $this->pdo->prepare(
                "SELECT * FROM {$this->table} 
                 WHERE (name LIKE ? OR email LIKE ?) AND deleted_at IS NULL 
                 ORDER BY created_at DESC 
                 LIMIT ?"
            );
            
            $stmt->execute([$searchTerm, $searchTerm, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error searching users: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Update user theme preference
     */
    public function updateTheme($id, $theme) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} 
                 SET theme = ?, updated_at = NOW() 
                 WHERE id = ? AND deleted_at IS NULL"
            );
            
            return $stmt->execute([$theme, $id]);
        } catch (\Exception $e) {
            error_log("Error updating theme: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user statistics
     */
    public function getStats() {
        try {
            $stmt = $this->pdo->query(
                "SELECT 
                    COUNT(*) as total_users,
                    COUNT(CASE WHEN email_verified_at IS NOT NULL THEN 1 END) as verified_users,
                    COUNT(CASE WHEN last_login IS NOT NULL THEN 1 END) as active_users,
                    MAX(created_at) as last_registration
                 FROM {$this->table} 
                 WHERE deleted_at IS NULL"
            );
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Error getting user statistics: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Restore soft deleted user
     */
    public function restore($id) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE {$this->table} 
                 SET deleted_at = NULL, updated_at = NOW() 
                 WHERE id = ?"
            );
            
            return $stmt->execute([$id]);
        } catch (\Exception $e) {
            error_log("Error restoring user: " . $e->getMessage());
            return false;
        }
    }
}
?>