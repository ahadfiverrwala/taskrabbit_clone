<?php
session_start();

// Check if user is logged in and is a task poster (user)
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'user') {
    echo "<script>alert('❌ Unauthorized access. Task posters only.'); window.location='login.php';</script>";
    exit();
}

// Database connection
$conn = new mysqli("localhost", "uccum1oo9ko4y", "ahad@server", "dbciot0araxgoh");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Get and validate data
        $task_id = intval($_POST['task_id']);
        $status = $conn->real_escape_string(trim($_POST['status']));
        $user_id = intval($_SESSION['user']['id']);
        
        if ($task_id <= 0) {
            throw new Exception("Invalid task ID.");
        }
        
        // Validate status
        $valid_statuses = ['Pending', 'In Progress', 'Completed'];
        if (!in_array($status, $valid_statuses)) {
            throw new Exception("Invalid status selected.");
        }
        
        // Check if task belongs to this user
        $check_stmt = $conn->prepare("SELECT id FROM tasks WHERE id = ? AND user_id = ?");
        $check_stmt->bind_param("ii", $task_id, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows == 0) {
            throw new Exception("You can only update status of your own tasks.");
        }
        
        // Update status using prepared statement
        $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
        
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("sii", $status, $task_id, $user_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            $check_stmt->close();
            $conn->close();
            
            echo "<script>
                alert('✅ Task status updated successfully to: $status'); 
                window.location.href='dashboard.php';
            </script>";
            exit();
        } else {
            throw new Exception("Error updating status: " . $stmt->error);
        }
        
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        echo "<script>
            alert('❌ " . addslashes($error_message) . "'); 
            window.location.href='dashboard.php';
        </script>";
    }
} else {
    echo "<script>alert('❌ Invalid request method.'); window.location='dashboard.php';</script>";
}
?>
