<?php
/**
 * Add Task Page
 * Form for creating new tasks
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

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize and validate input
        $title = sanitizeInput($_POST['title'] ?? '');
        $description = sanitizeInput($_POST['description'] ?? '');
        $dueDate = $_POST['due_date'] ?? '';
        $priority = $_POST['priority'] ?? 'medium';
        
        // Validation
        if (empty($title)) {
            $errors[] = 'Task title is required.';
        } elseif (strlen($title) > 255) {
            $errors[] = 'Task title must be less than 255 characters.';
        }
        
        if (strlen($description) > 1000) {
            $errors[] = 'Task description must be less than 1000 characters.';
        }
        
        if (!empty($dueDate)) {
            $dateTime = DateTime::createFromFormat('Y-m-d', $dueDate);
            if (!$dateTime || $dateTime->format('Y-m-d') !== $dueDate) {
                $errors[] = 'Please enter a valid due date.';
            }
        } else {
            $dueDate = null;
        }
        
        if (!in_array($priority, ['low', 'medium', 'high'])) {
            $priority = 'medium';
        }
        
        // Create task if no errors
        if (empty($errors)) {
            if ($taskManager->createTask($userId, $title, $description, $dueDate, $priority)) {
                $success = 'Task created successfully!';
                // Clear form data
                $_POST = [];
            } else {
                $errors[] = 'Failed to create task. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task - Task Manager</title>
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
                <a class="nav-link" href="dashboard.php">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="bi bi-plus-circle"></i> Add New Task
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($success); ?>
                                <br><a href="dashboard.php" class="btn btn-primary btn-sm mt-2">
                                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                                </a>
                                <button type="button" class="btn btn-success btn-sm mt-2" onclick="location.reload()">
                                    <i class="bi bi-plus"></i> Add Another Task
                                </button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Task Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" 
                                       placeholder="Enter task title" required maxlength="255">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          placeholder="Enter task description (optional)" maxlength="1000"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                <div class="form-text">Optional. Maximum 1000 characters.</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="due_date" class="form-label">Due Date</label>
                                    <input type="date" class="form-control" id="due_date" name="due_date" 
                                           value="<?php echo htmlspecialchars($_POST['due_date'] ?? ''); ?>" 
                                           min="<?php echo date('Y-m-d'); ?>">
                                    <div class="form-text">Optional. Leave blank for no due date.</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="priority" class="form-label">Priority</label>
                                    <select class="form-select" id="priority" name="priority">
                                        <option value="low" <?php echo ($_POST['priority'] ?? 'medium') === 'low' ? 'selected' : ''; ?>>
                                            Low Priority
                                        </option>
                                        <option value="medium" <?php echo ($_POST['priority'] ?? 'medium') === 'medium' ? 'selected' : ''; ?>>
                                            Medium Priority
                                        </option>
                                        <option value="high" <?php echo ($_POST['priority'] ?? 'medium') === 'high' ? 'selected' : ''; ?>>
                                            High Priority
                                        </option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="dashboard.php" class="btn btn-secondary me-md-2">
                                    <i class="bi bi-x"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check"></i> Create Task
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus title input
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('title').focus();
        });
        
        // Character counter for description
        const descriptionTextarea = document.getElementById('description');
        const maxLength = 1000;
        
        // Create character counter element
        const counterElement = document.createElement('div');
        counterElement.className = 'form-text text-end';
        counterElement.style.marginTop = '0.25rem';
        descriptionTextarea.parentNode.appendChild(counterElement);
        
        function updateCounter() {
            const remaining = maxLength - descriptionTextarea.value.length;
            counterElement.textContent = `${remaining} characters remaining`;
            counterElement.className = remaining < 100 ? 'form-text text-end text-warning' : 'form-text text-end';
        }
        
        descriptionTextarea.addEventListener('input', updateCounter);
        updateCounter(); // Initial count
    </script>
</body>
</html>

