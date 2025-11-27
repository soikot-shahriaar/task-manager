<?php
/**
 * TaskManager Class
 * Handles all task-related database operations
 */

class TaskManager {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Create a new task
     * @param int $userId User ID
     * @param string $title Task title
     * @param string $description Task description
     * @param string $dueDate Due date (Y-m-d format)
     * @param string $priority Task priority (low, medium, high)
     * @return bool True if successful, false otherwise
     */
    public function createTask($userId, $title, $description = '', $dueDate = null, $priority = 'medium') {
        try {
            $sql = "INSERT INTO tasks (user_id, title, description, due_date, priority) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$userId, $title, $description, $dueDate, $priority]);
        } catch (PDOException $e) {
            error_log("Create task error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all tasks for a user with optional filtering and sorting
     * @param int $userId User ID
     * @param string $status Filter by status (all, pending, completed)
     * @param string $sortBy Sort by field (created_at, due_date, priority, title)
     * @param string $sortOrder Sort order (ASC, DESC)
     * @return array Array of tasks
     */
    public function getTasks($userId, $status = 'all', $sortBy = 'created_at', $sortOrder = 'DESC') {
        try {
            $sql = "SELECT * FROM tasks WHERE user_id = ?";
            $params = [$userId];
            
            // Add status filter
            if ($status !== 'all') {
                $sql .= " AND status = ?";
                $params[] = $status;
            }
            
            // Add sorting
            $allowedSortFields = ['created_at', 'due_date', 'priority', 'title', 'status'];
            $allowedSortOrders = ['ASC', 'DESC'];
            
            if (in_array($sortBy, $allowedSortFields) && in_array($sortOrder, $allowedSortOrders)) {
                if ($sortBy === 'priority') {
                    // Custom priority sorting: high, medium, low
                    $sql .= " ORDER BY FIELD(priority, 'high', 'medium', 'low')";
                    if ($sortOrder === 'DESC') {
                        $sql .= " DESC";
                    }
                } else {
                    $sql .= " ORDER BY $sortBy $sortOrder";
                }
            }
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get tasks error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get a single task by ID for a specific user
     * @param int $taskId Task ID
     * @param int $userId User ID
     * @return array|false Task data or false if not found
     */
    public function getTask($taskId, $userId) {
        try {
            $sql = "SELECT * FROM tasks WHERE id = ? AND user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$taskId, $userId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Get task error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update a task
     * @param int $taskId Task ID
     * @param int $userId User ID
     * @param string $title Task title
     * @param string $description Task description
     * @param string $dueDate Due date (Y-m-d format)
     * @param string $status Task status (pending, completed)
     * @param string $priority Task priority (low, medium, high)
     * @return bool True if successful, false otherwise
     */
    public function updateTask($taskId, $userId, $title, $description = '', $dueDate = null, $status = 'pending', $priority = 'medium') {
        try {
            $sql = "UPDATE tasks SET title = ?, description = ?, due_date = ?, status = ?, priority = ? WHERE id = ? AND user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$title, $description, $dueDate, $status, $priority, $taskId, $userId]);
        } catch (PDOException $e) {
            error_log("Update task error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update task status only
     * @param int $taskId Task ID
     * @param int $userId User ID
     * @param string $status New status (pending, completed)
     * @return bool True if successful, false otherwise
     */
    public function updateTaskStatus($taskId, $userId, $status) {
        try {
            $sql = "UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$status, $taskId, $userId]);
        } catch (PDOException $e) {
            error_log("Update task status error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete a task
     * @param int $taskId Task ID
     * @param int $userId User ID
     * @return bool True if successful, false otherwise
     */
    public function deleteTask($taskId, $userId) {
        try {
            $sql = "DELETE FROM tasks WHERE id = ? AND user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$taskId, $userId]);
        } catch (PDOException $e) {
            error_log("Delete task error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get task statistics for a user
     * @param int $userId User ID
     * @return array Task statistics
     */
    public function getTaskStats($userId) {
        try {
            $stats = [
                'total' => 0,
                'pending' => 0,
                'completed' => 0,
                'overdue' => 0
            ];
            
            // Get total and status counts
            $sql = "SELECT status, COUNT(*) as count FROM tasks WHERE user_id = ? GROUP BY status";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            
            while ($row = $stmt->fetch()) {
                $stats[$row['status']] = $row['count'];
                $stats['total'] += $row['count'];
            }
            
            // Get overdue count
            $sql = "SELECT COUNT(*) as count FROM tasks WHERE user_id = ? AND status = 'pending' AND due_date < CURDATE()";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            $result = $stmt->fetch();
            $stats['overdue'] = $result['count'];
            
            return $stats;
        } catch (PDOException $e) {
            error_log("Get task stats error: " . $e->getMessage());
            return ['total' => 0, 'pending' => 0, 'completed' => 0, 'overdue' => 0];
        }
    }
    
    /**
     * Search tasks by title or description
     * @param int $userId User ID
     * @param string $searchTerm Search term
     * @return array Array of matching tasks
     */
    public function searchTasks($userId, $searchTerm) {
        try {
            $sql = "SELECT * FROM tasks WHERE user_id = ? AND (title LIKE ? OR description LIKE ?) ORDER BY created_at DESC";
            $searchPattern = '%' . $searchTerm . '%';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId, $searchPattern, $searchPattern]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Search tasks error: " . $e->getMessage());
            return [];
        }
    }
}
?>

