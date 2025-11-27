<?php
/**
 * Edit Task Page
 * Form for editing existing tasks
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

// Get task ID from URL
$taskId = intval($_GET['id'] ?? 0);

// Get task data
$task = $taskManager->getTask($taskId, $userId);
if (!$task) {
    header('Location: ' . getAbsolutePath('pages/dashboard.php'));
    exit();
}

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
        $status = $_POST['status'] ?? 'pending';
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
        
        if (!in_array($status, ['pending', 'completed'])) {
            $status = 'pending';
        }
        
        if (!in_array($priority, ['low', 'medium', 'high'])) {
            $priority = 'medium';
        }
        
        // Update task if no errors
        if (empty($errors)) {
            if ($taskManager->updateTask($taskId, $userId, $title, $description, $dueDate, $status, $priority)) {
                $success = 'Task updated successfully!';
                // Refresh task data
                $task = $taskManager->getTask($taskId, $userId);
            } else {
                $errors[] = 'Failed to update task. Please try again.';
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
    <title>Edit Task - Task Manager</title>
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

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square"></i> Edit Task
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
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Task Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($_POST['title'] ?? $task['title']); ?>" 
                                       placeholder="Enter task title" required maxlength="255">
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          placeholder="Enter task description (optional)" maxlength="1000"><?php echo htmlspecialchars($_POST['description'] ?? $task['description']); ?></textarea>
                                <div class="form-text">Optional. Maximum 1000 characters.</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="due_date" class="form-label">Due Date</label>
                                    <input type="date" class="form-control" id="due_date" name="due_date" 
                                           value="<?php echo htmlspecialchars($_POST['due_date'] ?? $task['due_date']); ?>">
                                    <div class="form-text">Optional. Leave blank for no due date.</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="priority" class="form-label">Priority</label>
                                    <select class="form-select" id="priority" name="priority">
                                        <?php 
                                        $currentPriority = $_POST['priority'] ?? $task['priority'];
                                        $priorities = ['low' => 'Low Priority', 'medium' => 'Medium Priority', 'high' => 'High Priority'];
                                        foreach ($priorities as $value => $label): 
                                        ?>
                                            <option value="<?php echo $value; ?>" <?php echo $currentPriority === $value ? 'selected' : ''; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <?php 
                                    $currentStatus = $_POST['status'] ?? $task['status'];
                                    $statuses = ['pending' => 'Pending', 'completed' => 'Completed'];
                                    foreach ($statuses as $value => $label): 
                                    ?>
                                        <option value="<?php echo $value; ?>" <?php echo $currentStatus === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> 
                                    Created: <?php echo date('M j, Y g:i A', strtotime($task['created_at'])); ?>
                                    <?php if ($task['updated_at'] !== $task['created_at']): ?>
                                        | Last updated: <?php echo date('M j, Y g:i A', strtotime($task['updated_at'])); ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="dashboard.php" class="btn btn-secondary me-md-2">
                                    <i class="bi bi-x"></i> Cancel
                                </a>
                                <button type="button" class="btn btn-danger me-md-2" onclick="deleteTask()">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check"></i> Update Task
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
        
        // Delete task function
        function deleteTask() {
            if (confirm('Are you sure you want to delete this task? This action cannot be undone.')) {
                // Create a form to submit delete request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'dashboard.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete_task';
                
                const taskIdInput = document.createElement('input');
                taskIdInput.type = 'hidden';
                taskIdInput.name = 'task_id';
                taskIdInput.value = '<?php echo $taskId; ?>';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = 'csrf_token';
                csrfInput.value = '<?php echo generateCSRFToken(); ?>';
                
                form.appendChild(actionInput);
                form.appendChild(taskIdInput);
                form.appendChild(csrfInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>

