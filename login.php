<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "uccum1oo9ko4y", "ahad@server", "dbciot0araxgoh");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Get and sanitize form data
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $password = trim($_POST['password']);
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please enter a valid email address.");
        }
        
        // Validate required fields
        if (empty($email) || empty($password)) {
            throw new Exception("Please fill in all fields.");
        }
        
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
        
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user_data = $result->fetch_assoc();
            $_SESSION['user'] = $user_data;
            $stmt->close();
            $conn->close();
            
            echo "<script>
                alert('✅ Login successful! Welcome back!'); 
                window.location.href='dashboard.php';
            </script>";
            exit();
        } else {
            throw new Exception("Invalid email or password. Please try again.");
        }
        
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        echo "<script>
            alert('❌ " . addslashes($error_message) . "'); 
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - TaskRabbit Pro</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .login-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 3rem;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 450px;
      margin: 2rem;
    }
    
    .logo-section {
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .logo {
      font-size: 2.5rem;
      color: #667eea;
      margin-bottom: 0.5rem;
    }
    
    .welcome-text {
      font-size: 1.8rem;
      font-weight: 700;
      color: #333;
      margin-bottom: 0.5rem;
    }
    
    .subtitle {
      color: #666;
      font-size: 1rem;
      margin-bottom: 2rem;
    }
    
    .form-group {
      margin-bottom: 1.5rem;
      position: relative;
    }
    
    .form-label {
      display: block;
      margin-bottom: 0.5rem;
      color: #333;
      font-weight: 600;
      font-size: 0.9rem;
    }
    
    .form-input {
      width: 100%;
      padding: 1rem 1rem 1rem 3rem;
      border: 2px solid #e1e8ed;
      border-radius: 12px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: white;
    }
    
    .form-input:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .input-icon {
      position: absolute;
      left: 1rem;
      top: 2.2rem;
      color: #667eea;
      font-size: 1.1rem;
    }
    
    .login-btn {
      width: 100%;
      padding: 1rem;
      background: linear-gradient(45deg, #667eea, #764ba2);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    
    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }
    
    .login-btn:active {
      transform: translateY(0);
    }
    
    .divider {
      text-align: center;
      margin: 2rem 0;
      position: relative;
      color: #666;
    }
    
    .divider::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 1px;
      background: #e1e8ed;
    }
    
    .divider span {
      background: rgba(255, 255, 255, 0.95);
      padding: 0 1rem;
    }
    
    .links-section {
      text-align: center;
    }
    
    .link {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .link:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    
    .back-link {
      color: #666;
      font-size: 0.9rem;
      margin-top: 1rem;
      display: inline-block;
    }
    
    .alert {
      background: #f8d7da;
      color: #721c24;
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      border: 1px solid #f5c6cb;
    }
    
    .loading {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid #ffffff;
      border-top: 3px solid transparent;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    /* Responsive Design */
    @media (max-width: 480px) {
      .login-container {
        margin: 1rem;
        padding: 2rem;
      }
      
      .welcome-text {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <!-- Logo Section -->
    <div class="logo-section">
      <div class="logo">
        <i class="fas fa-tasks"></i>
      </div>
      <h1 class="welcome-text">Welcome Back!</h1>
      <p class="subtitle">Sign in to access your TaskRabbit Pro dashboard</p>
    </div>

    <!-- Login Form -->
    <form method="post" id="loginForm">
      <div class="form-group">
        <label class="form-label" for="email">
          <i class="fas fa-envelope"></i> Email Address
        </label>
        <div style="position: relative;">
          <i class="fas fa-envelope input-icon"></i>
          <input 
            id="email"
            name="email" 
            type="email" 
            class="form-input"
            placeholder="Enter your email address" 
            required
          >
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">
          <i class="fas fa-lock"></i> Password
        </label>
        <div style="position: relative;">
          <i class="fas fa-lock input-icon"></i>
          <input 
            id="password"
            name="password" 
            type="password" 
            class="form-input"
            placeholder="Enter your password" 
            required
          >
        </div>
      </div>

      <button type="submit" class="login-btn" id="loginBtn">
        <i class="fas fa-sign-in-alt"></i>
        <span>Sign In</span>
      </button>
    </form>

    <!-- Divider -->
    <div class="divider">
      <span>OR</span>
    </div>

    <!-- Links Section -->
    <div class="links-section">
      <p>Don't have an account? 
        <a href="signup.php" class="link">
          <i class="fas fa-user-plus"></i> Create Account
        </a>
      </p>
      <a href="index.php" class="link back-link">
        <i class="fas fa-arrow-left"></i> Back to Home
      </a>
    </div>
  </div>

  <script>
    // Enhanced form handling
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const btn = document.getElementById('loginBtn');
      const btnText = btn.querySelector('span');
      
      // Add loading state
      btnText.innerHTML = '<div class="loading"></div> Signing in...';
      btn.disabled = true;
      
      // Re-enable after 3 seconds if still on page
      setTimeout(() => {
        btnText.innerHTML = 'Sign In';
        btn.disabled = false;
      }, 3000);
    });

    // Add smooth focus transitions
    document.querySelectorAll('.form-input').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.02)';
        this.parentElement.style.transition = 'transform 0.2s ease';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
      });
    });
  </script>
</body>
</html>
