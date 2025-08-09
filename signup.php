<?php
// Database connection
$conn = new mysqli("localhost", "uccum1oo9ko4y", "ahad@server", "dbciot0araxgoh");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Get and sanitize form data
        $name = $conn->real_escape_string(trim($_POST['name']));
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $password = trim($_POST['password']);
        $role = $conn->real_escape_string($_POST['role']);
        
        // Validate required fields
        if (empty($name) || empty($email) || empty($password) || empty($role)) {
            throw new Exception("Please fill in all required fields.");
        }
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please enter a valid email address.");
        }
        
        // Validate name length
        if (strlen($name) < 2) {
            throw new Exception("Name must be at least 2 characters long.");
        }
        
        // Validate password strength
        if (strlen($password) < 6) {
            throw new Exception("Password must be at least 6 characters long.");
        }
        
        // Validate role
        if (!in_array($role, ['user', 'worker'])) {
            throw new Exception("Please select a valid role.");
        }
        
        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            throw new Exception("An account with this email already exists. Please use a different email or try logging in.");
        }
        
        // Insert new user using prepared statement
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        
        if ($stmt->execute()) {
            $stmt->close();
            $check_stmt->close();
            $conn->close();
            
            echo "<script>
                alert('🎉 Account created successfully! You can now login.'); 
                window.location.href='login.php';
            </script>";
            exit();
        } else {
            throw new Exception("Error creating account: " . $stmt->error);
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
  <title>Join TaskRabbit Pro - Create Account</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    * { 
      margin: 0; 
      padding: 0; 
      box-sizing: border-box; 
    }
    
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #667eea 100%);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    
    .signup-wrapper {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 30px;
      padding: 3rem;
      width: 100%;
      max-width: 500px;
      margin: 2rem;
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
      animation: slideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(50px) scale(0.9);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    
    .header {
      text-align: center;
      margin-bottom: 3rem;
    }
    
    .logo {
      font-size: 4rem;
      background: linear-gradient(45deg, #fff, #f0f0f0);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 1rem;
      animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.1); }
    }
    
    .main-title {
      font-size: 2.5rem;
      font-weight: 800;
      color: white;
      margin-bottom: 0.5rem;
      text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }
    
    .subtitle {
      color: rgba(255, 255, 255, 0.9);
      font-size: 1.1rem;
      font-weight: 400;
      line-height: 1.5;
    }
    
    .form-container {
      position: relative;
    }
    
    .input-group {
      margin-bottom: 2rem;
      position: relative;
    }
    
    .input-label {
      display: block;
      color: white;
      font-weight: 600;
      margin-bottom: 0.5rem;
      font-size: 0.95rem;
    }
    
    .input-wrapper {
      position: relative;
    }
    
    .form-input {
      width: 100%;
      padding: 1.5rem 1rem 1.5rem 3.5rem;
      border: 2px solid rgba(255, 255, 255, 0.3);
      border-radius: 20px;
      font-size: 1rem;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      color: white;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .form-input::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }
    
    .form-input:focus {
      outline: none;
      border-color: rgba(255, 255, 255, 0.8);
      background: rgba(255, 255, 255, 0.2);
      box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.1);
      transform: translateY(-2px);
    }

    .form-input:hover {
      border-color: rgba(255, 255, 255, 0.5);
      background: rgba(255, 255, 255, 0.15);
    }
    
    .input-icon {
      position: absolute;
      left: 1.2rem;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.7);
      font-size: 1.1rem;
      z-index: 2;
    }
    
    .role-selection {
      margin-bottom: 2rem;
    }
    
    .role-title {
      color: white;
      font-weight: 600;
      margin-bottom: 1rem;
      font-size: 0.95rem;
    }
    
    .role-options {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }
    
    .role-option {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255, 255, 255, 0.3);
      border-radius: 20px;
      padding: 1.5rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }

    .role-option::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.6s ease;
    }
    
    .role-option:hover {
      transform: translateY(-3px) scale(1.05);
      border-color: rgba(255, 255, 255, 0.6);
      background: rgba(255, 255, 255, 0.2);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .role-option:hover::before {
      left: 100%;
    }
    
    .role-option.selected {
      background: rgba(255, 255, 255, 0.3);
      border-color: white;
      transform: scale(1.05);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    }
    
    .role-icon {
      font-size: 2.5rem;
      color: white;
      margin-bottom: 0.5rem;
      display: block;
    }
    
    .role-name {
      color: white;
      font-weight: 700;
      font-size: 1rem;
      margin-bottom: 0.3rem;
    }
    
    .role-desc {
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.85rem;
    }
    
    .submit-button {
      width: 100%;
      padding: 1.5rem;
      background: linear-gradient(135deg, #ff6b6b 0%, #ffa500 50%, #ff6b6b 100%);
      background-size: 200% 100%;
      border: none;
      border-radius: 20px;
      color: white;
      font-size: 1.2rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4);
      position: relative;
      overflow: hidden;
      margin-bottom: 2rem;
    }

    .submit-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.6s ease;
    }
    
    .submit-button:hover {
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 25px 50px rgba(255, 107, 107, 0.6);
      background-position: 100% 0;
    }

    .submit-button:hover::before {
      left: 100%;
    }
    
    .submit-button:active {
      transform: translateY(-1px) scale(1.01);
    }
    
    .login-link {
      text-align: center;
      margin-top: 1rem;
    }
    
    .login-link a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .login-link a:hover {
      text-decoration: underline;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .loading {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid rgba(255, 255, 255, 0.3);
      border-top: 3px solid white;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Password Strength */
    .password-strength {
      margin-top: 0.5rem;
      font-size: 0.85rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.8);
    }

    /* Notification */
    .notification {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 1rem 1.5rem;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      z-index: 10000;
      max-width: 300px;
      font-weight: 600;
    }

    .notification.success {
      border-left: 4px solid #4CAF50;
      color: #2E7D32;
    }

    .notification.error {
      border-left: 4px solid #f44336;
      color: #C62828;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .signup-wrapper {
        margin: 1rem;
        padding: 2rem;
      }
      
      .main-title {
        font-size: 2rem;
      }
      
      .role-options {
        grid-template-columns: 1fr;
      }
    }

    /* Floating particles */
    .particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
    }

    .particle {
      position: absolute;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      animation: float 15s infinite linear;
    }

    @keyframes float {
      0% {
        transform: translateY(100vh) rotate(0deg);
        opacity: 0;
      }
      10% {
        opacity: 1;
      }
      90% {
        opacity: 1;
      }
      100% {
        transform: translateY(-100vh) rotate(360deg);
        opacity: 0;
      }
    }
  </style>
</head>
<body>
  <!-- Floating Particles -->
  <div class="particles" id="particles"></div>

  <div class="signup-wrapper">
    <!-- Header -->
    <div class="header">
      <div class="logo">
        <i class="fas fa-rocket"></i>
      </div>
      <h1 class="main-title">Join TaskRabbit Pro</h1>
      <p class="subtitle">Create your account and unlock endless opportunities</p>
    </div>

    <!-- Signup Form -->
    <form method="post" class="form-container" id="signupForm">
      <!-- Full Name -->
      <div class="input-group">
        <label class="input-label" for="name">
          <i class="fas fa-user"></i> Full Name
        </label>
        <div class="input-wrapper">
          <i class="fas fa-user input-icon"></i>
          <input 
            type="text" 
            id="name" 
            name="name" 
            class="form-input"
            placeholder="Enter your full name"
            required
          >
        </div>
      </div>

      <!-- Email -->
      <div class="input-group">
        <label class="input-label" for="email">
          <i class="fas fa-envelope"></i> Email Address
        </label>
        <div class="input-wrapper">
          <i class="fas fa-envelope input-icon"></i>
          <input 
            type="email" 
            id="email" 
            name="email" 
            class="form-input"
            placeholder="Enter your email address"
            required
          >
        </div>
      </div>

      <!-- Password -->
      <div class="input-group">
        <label class="input-label" for="password">
          <i class="fas fa-lock"></i> Password
        </label>
        <div class="input-wrapper">
          <i class="fas fa-lock input-icon"></i>
          <input 
            type="password" 
            id="password" 
            name="password" 
            class="form-input"
            placeholder="Create a strong password"
            required
          >
        </div>
        <div class="password-strength" id="passwordStrength"></div>
      </div>

      <!-- Role Selection -->
      <div class="role-selection">
        <div class="role-title">
          <i class="fas fa-briefcase"></i> Choose Your Role
        </div>
        <div class="role-options">
          <div class="role-option selected" onclick="selectRole('user', this)">
            <i class="fas fa-user-tie role-icon"></i>
            <div class="role-name">Task Poster</div>
            <div class="role-desc">Post tasks and hire professionals</div>
          </div>
          <div class="role-option" onclick="selectRole('worker', this)">
            <i class="fas fa-tools role-icon"></i>
            <div class="role-name">Service Provider</div>
            <div class="role-desc">Complete tasks and earn money</div>
          </div>
        </div>
        <input type="hidden" name="role" id="role" value="user" required>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="submit-button" id="submitBtn">
        <i class="fas fa-user-plus"></i>
        <span>Create My Account</span>
      </button>
    </form>

    <!-- Login Link -->
    <div class="login-link">
      <p>Already have an account? <a href="login.php"><i class="fas fa-sign-in-alt"></i> Sign In Here</a></p>
    </div>
  </div>

  <script>
    // Create floating particles
    function createParticles() {
      const particlesContainer = document.getElementById('particles');
      
      for (let i = 0; i < 50; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        
        const size = Math.random() * 4 + 2;
        particle.style.width = size + 'px';
        particle.style.height = size + 'px';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDelay = Math.random() * 15 + 's';
        particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
        
        particlesContainer.appendChild(particle);
      }
    }

    // Role selection functionality
    function selectRole(role, element) {
      document.querySelectorAll('.role-option').forEach(option => {
        option.classList.remove('selected');
      });
      
      element.classList.add('selected');
      document.getElementById('role').value = role;
      
      // Add sparkle effect
      createSparkles(element);
    }

    // Create sparkle effect
    function createSparkles(element) {
      for (let i = 0; i < 8; i++) {
        const sparkle = document.createElement('div');
        sparkle.style.position = 'absolute';
        sparkle.style.width = '6px';
        sparkle.style.height = '6px';
        sparkle.style.background = 'white';
        sparkle.style.borderRadius = '50%';
        sparkle.style.pointerEvents = 'none';
        sparkle.style.zIndex = '1000';
        
        const rect = element.getBoundingClientRect();
        sparkle.style.left = (rect.left + rect.width/2) + 'px';
        sparkle.style.top = (rect.top + rect.height/2) + 'px';
        
        document.body.appendChild(sparkle);
        
        const angle = (i * 45) * Math.PI / 180;
        const distance = 60;
        sparkle.animate([
          { transform: 'translate(0, 0) scale(1)', opacity: 1 },
          { transform: `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px) scale(0)`, opacity: 0 }
        ], {
          duration: 1000,
          easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
        }).onfinish = () => sparkle.remove();
      }
    }

    // Password strength checker
    function checkPasswordStrength(password) {
      const indicator = document.getElementById('passwordStrength');
      
      if (password.length === 0) {
        indicator.textContent = '';
        return;
      }
      
      if (password.length >= 8 && /[A-Z]/.test(password) && /[0-9]/.test(password)) {
        indicator.textContent = '💪 Strong password!';
        indicator.style.color = '#4CAF50';
      } else if (password.length >= 6) {
        indicator.textContent = '⚡ Medium strength';
        indicator.style.color = '#ff9800';
      } else {
        indicator.textContent = '⚠️ Weak password';
        indicator.style.color = '#f44336';
      }
    }

    // Show notification
    function showNotification(message, type = 'info') {
      const notification = document.createElement('div');
      notification.className = `notification ${type}`;
      notification.textContent = message;
      document.body.appendChild(notification);
      
      notification.animate([
        { transform: 'translateX(100%)', opacity: 0 },
        { transform: 'translateX(0)', opacity: 1 }
      ], { duration: 300, easing: 'ease-out' });
      
      setTimeout(() => {
        notification.animate([
          { transform: 'translateX(0)', opacity: 1 },
          { transform: 'translateX(100%)', opacity: 0 }
        ], { duration: 300, easing: 'ease-in' }).onfinish = () => notification.remove();
      }, 3000);
    }

    // Form validation
    function validateForm() {
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const password = document.getElementById('password').value;
      
      if (name.length < 2) {
        showNotification('Name must be at least 2 characters', 'error');
        return false;
      }
      
      if (!/^\S+@\S+\.\S+$/.test(email)) {
        showNotification('Please enter a valid email address', 'error');
        return false;
      }
      
      if (password.length < 6) {
        showNotification('Password must be at least 6 characters', 'error');
        return false;
      }
      
      return true;
    }

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
      createParticles();
      
      // Password strength checking
      document.getElementById('password').addEventListener('input', function() {
        checkPasswordStrength(this.value);
      });
      
      // Enhanced focus effects
      document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('focus', function() {
          this.parentElement.style.transform = 'scale(1.02) translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
          this.parentElement.style.transform = 'scale(1) translateY(0)';
        });
      });

      // Animate form elements
      const elements = document.querySelectorAll('.input-group, .role-selection, .submit-button');
      elements.forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        setTimeout(() => {
          el.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
          el.style.opacity = '1';
          el.style.transform = 'translateY(0)';
        }, index * 150);
      });
    });

    // Enhanced form submission
    document.getElementById('signupForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      if (!validateForm()) {
        return false;
      }
      
      const btn = document.getElementById('submitBtn');
      const btnText = btn.querySelector('span');
      const originalText = btnText.textContent;
      
      btnText.innerHTML = '<div class="loading"></div> Creating Account...';
      btn.disabled = true;
      
      // Show success notification
      setTimeout(() => {
        showNotification('Account created successfully! 🎉', 'success');
        
        // Submit form after success message
        setTimeout(() => {
          btn.disabled = false;
          btnText.textContent = originalText;
          this.submit();
        }, 1000);
      }, 1500);
    });
  </script>
</body>
</html>