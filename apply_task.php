<?php
session_start();

// Check if user is logged in and is a worker
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'worker') {
    echo "<script>alert('❌ Unauthorized access. Workers only.'); window.location='login.php';</script>";
    exit();
}

// Database connection
$conn = new mysqli("localhost", "uccum1oo9ko4y", "ahad@server", "dbciot0araxgoh");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle task application
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Get and validate data
        $task_id = intval($_POST['task_id']);
        $worker_id = intval($_SESSION['user']['id']);
        
        if ($task_id <= 0 || $worker_id <= 0) {
            throw new Exception("Invalid task or user data.");
        }
        
        // Check if already applied
        $check_stmt = $conn->prepare("SELECT id FROM applications WHERE task_id = ? AND worker_id = ?");
        $check_stmt->bind_param("ii", $task_id, $worker_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            throw new Exception("You have already applied for this task.");
        }
        
        // Insert application using prepared statement
        $stmt = $conn->prepare("INSERT INTO applications (task_id, worker_id) VALUES (?, ?)");
        
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("ii", $task_id, $worker_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            $check_stmt->close();
            $conn->close();
            
            echo "<script>
                alert('✅ Applied successfully! The task poster will review your application.'); 
                window.location.href='dashboard.php';
            </script>";
            exit();
        } else {
            throw new Exception("Error submitting application: " . $stmt->error);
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
