<?php
/**
 * Dashboard Page
 * Main task management interface
 */

require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/TaskManager.php';

// Require login
requireLogin();

// Initialize TaskManager
$pdo = getDBConnection();
$taskManager = new TaskManager($pdo);
$userId = getCurrentUserId();

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit();
    }
    
    switch ($_POST['action']) {
        case 'toggle_status':
            $taskId = intval($_POST['task_id'] ?? 0);
            $newStatus = $_POST['status'] === 'completed' ? 'pending' : 'completed';
            $success = $taskManager->updateTaskStatus($taskId, $userId, $newStatus);
            echo json_encode(['success' => $success]);
            exit();
            
        case 'delete_task':
            $taskId = intval($_POST['task_id'] ?? 0);
            $success = $taskManager->deleteTask($taskId, $userId);
            echo json_encode(['success' => $success]);
            exit();
    }
}

// Get filter parameters
$statusFilter = $_GET['status'] ?? 'all';
$sortBy = $_GET['sort'] ?? 'created_at';
$sortOrder = $_GET['order'] ?? 'DESC';
$searchTerm = $_GET['search'] ?? '';

// Get tasks
if (!empty($searchTerm)) {
    $tasks = $taskManager->searchTasks($userId, $searchTerm);
} else {
    $tasks = $taskManager->getTasks($userId, $statusFilter, $sortBy, $sortOrder);
}

// Get task statistics
$stats = $taskManager->getTaskStats($userId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Task Manager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-check-square"></i> Task Manager
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars(getCurrentUsername()); ?>!</span>
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $stats['total']; ?></div>
                    <div class="stats-label">Total Tasks</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $stats['pending']; ?></div>
                    <div class="stats-label">Pending</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $stats['completed']; ?></div>
                    <div class="stats-label">Completed</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $stats['overdue']; ?></div>
                    <div class="stats-label">Overdue</div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="filter-section">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <form method="GET" class="d-flex">
                        <div class="search-box flex-grow-1 me-2">
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Search tasks..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>
                        <?php if (!empty($searchTerm)): ?>
                            <a href="dashboard.php" class="btn btn-outline-secondary ms-2">
                                <i class="bi bi-x"></i>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-end">
                        <div class="btn-group me-2" role="group">
                            <a href="?status=all" class="btn <?php echo $statusFilter === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
                            <a href="?status=pending" class="btn <?php echo $statusFilter === 'pending' ? 'btn-primary' : 'btn-outline-primary'; ?>">Pending</a>
                            <a href="?status=completed" class="btn <?php echo $statusFilter === 'completed' ? 'btn-primary' : 'btn-outline-primary'; ?>">Completed</a>
                        </div>
                        <a href="add_task.php" class="btn btn-success">
                            <i class="bi bi-plus"></i> Add Task
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks Section -->
        <div class="tasks-section">
            <?php if (empty($tasks)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <h3>No tasks found</h3>
                    <p class="empty-text">
                        <?php if (!empty($searchTerm)): ?>
                            No tasks match your search criteria.
                        <?php else: ?>
                            Get started by creating your first task!
                        <?php endif; ?>
                    </p>
                    <?php if (empty($searchTerm)): ?>
                        <a href="add_task.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-plus-circle"></i> Create Your First Task
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="tasks-container">
                    <?php foreach ($tasks as $task): ?>
                        <div class="task-wrapper">
                            <article class="task-card <?php echo $task['status'] === 'completed' ? 'task-completed' : ''; ?> 
                                        priority-<?php echo $task['priority']; ?>
                                        <?php 
                                        if ($task['due_date'] && $task['status'] === 'pending') {
                                            $today = date('Y-m-d');
                                            if ($task['due_date'] === $today) echo 'due-today';
                                            elseif ($task['due_date'] < $today) echo 'due-overdue';
                                        }
                                        ?>">
                                
                                <!-- Task Header -->
                                <header class="task-header">
                                    <div class="task-title-section">
                                        <h3 class="task-title"><?php echo htmlspecialchars($task['title']); ?></h3>
                                        <div class="task-priority-indicator"></div>
                                    </div>
                                    <div class="task-actions">
                                        <div class="dropdown">
                                            <button class="btn btn-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="edit_task.php?id=<?php echo $task['id']; ?>">
                                                        <i class="bi bi-pencil"></i> Edit Task
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button class="dropdown-item text-danger" onclick="deleteTask(<?php echo $task['id']; ?>)">
                                                        <i class="bi bi-trash"></i> Delete Task
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </header>
                                
                                <!-- Task Content -->
                                <div class="task-content">
                                    <?php if (!empty($task['description'])): ?>
                                        <p class="task-description">
                                            <?php echo htmlspecialchars(substr($task['description'], 0, 120)); ?>
                                            <?php if (strlen($task['description']) > 120) echo '...'; ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <div class="task-meta">
                                        <div class="task-date">
                                            <i class="bi bi-calendar-event"></i>
                                            <span><?php echo formatDate($task['due_date']); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Task Footer -->
                                <footer class="task-footer">
                                    <div class="task-badges">
                                        <span class="badge status-badge <?php echo getStatusBadgeClass($task['status']); ?>">
                                            <i class="bi bi-<?php echo $task['status'] === 'completed' ? 'check-circle' : 'clock'; ?>"></i>
                                            <?php echo ucfirst($task['status']); ?>
                                        </span>
                                        <span class="badge priority-badge <?php echo getPriorityBadgeClass($task['priority']); ?>">
                                            <i class="bi bi-flag"></i>
                                            <?php echo ucfirst($task['priority']); ?>
                                        </span>
                                    </div>
                                    <button class="btn btn-toggle <?php echo $task['status'] === 'completed' ? 'btn-undo' : 'btn-complete'; ?>" 
                                            onclick="toggleTaskStatus(<?php echo $task['id']; ?>, '<?php echo $task['status']; ?>')"
                                            title="<?php echo $task['status'] === 'completed' ? 'Mark as pending' : 'Mark as completed'; ?>">
                                        <i class="bi bi-<?php echo $task['status'] === 'completed' ? 'arrow-counterclockwise' : 'check-lg'; ?>"></i>
                                    </button>
                                </footer>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- CSRF Token for AJAX -->
    <input type="hidden" id="csrf_token" value="<?php echo generateCSRFToken(); ?>">

    <!-- Main Footer -->
    <footer class="main-footer px-5">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-brand">
                    <i class="bi bi-check-square"></i>
                    <span>Task Manager</span>
                </div>
                <p class="footer-description">
                    Organize your tasks efficiently with our modern task management system.
                </p>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="add_task.php">Add Task</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Features</h4>
                <ul class="footer-links">
                    <li>Task Management</li>
                    <li>Priority Levels</li>
                    <li>Due Date Tracking</li>
                    <li>Status Updates</li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Support</h4>
                <ul class="footer-links">
                    <li><a href="#" onclick="showHelp()">Help Center</a></li>
                    <li><a href="#" onclick="showAbout()">About</a></li>
                    <li><a href="#" onclick="showContact()">Contact</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-copyright">
                <span>© 2025 Task Manager. All rights reserved.</span>
            </div>
            <div class="footer-credits">
                <span>Developed by </span>
                <a href="https://rivertheme.com" target="_blank" rel="noopener">RiverTheme</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/dashboard.js"></script>
</body>
</html>

