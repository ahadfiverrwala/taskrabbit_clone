<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "uccum1oo9ko4y", "ahad@server", "dbciot0araxgoh");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Get and sanitize form data
        $title = $conn->real_escape_string(trim($_POST['title']));
        $description = $conn->real_escape_string(trim($_POST['desc']));
        $budget = floatval($_POST['budget']);
        $deadline = $conn->real_escape_string($_POST['deadline']);
        $location = $conn->real_escape_string(trim($_POST['location']));
        $category = $conn->real_escape_string($_POST['category']);
        $user_id = intval($_SESSION['user']['id']);
        
        // Validate required fields
        if (empty($title) || empty($description) || empty($location) || $budget <= 0) {
            throw new Exception("Please fill in all required fields with valid data.");
        }
        
        // Validate deadline is not in the past
        if (strtotime($deadline) < strtotime(date('Y-m-d'))) {
            throw new Exception("Deadline cannot be in the past.");
        }
        
        // Insert task into database using prepared statement
        $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, budget, deadline, location, category) VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            throw new Exception("Database prepare error: " . $conn->error);
        }
        
        $stmt->bind_param("issdsss", $user_id, $title, $description, $budget, $deadline, $location, $category);
        
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            echo "<script>
                alert('✅ Task posted successfully!'); 
                window.location.href='dashboard.php';
            </script>";
            exit();
        } else {
            throw new Exception("Error posting task: " . $stmt->error);
        }
        
    } catch (Exception $e) {
        $error_message = $e->getMessage();
        echo "<script>
            alert('❌ Error: " . addslashes($error_message) . "'); 
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post Task - TaskRabbit Pro</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .post-task-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 3rem;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
      margin: 2rem;
    }
    
    .header-section {
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .logo {
      font-size: 2.5rem;
      color: #f5576c;
      margin-bottom: 0.5rem;
    }
    
    .page-title {
      font-size: 2rem;
      font-weight: 700;
      color: #333;
      margin-bottom: 0.5rem;
    }
    
    .subtitle {
      color: #666;
      font-size: 1rem;
      margin-bottom: 2rem;
    }
    
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .form-group {
      margin-bottom: 1.5rem;
      position: relative;
    }
    
    .form-group.full-width {
      grid-column: span 2;
    }
    
    .form-label {
      display: block;
      margin-bottom: 0.5rem;
      color: #333;
      font-weight: 600;
      font-size: 0.9rem;
    }
    
    .form-input, .form-textarea, .form-select {
      width: 100%;
      padding: 1rem 1rem 1rem 3rem;
      border: 2px solid #e1e8ed;
      border-radius: 12px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: white;
      font-family: inherit;
    }
    
    .form-textarea {
      min-height: 120px;
      resize: vertical;
    }
    
    .form-input:focus, .form-textarea:focus, .form-select:focus {
      outline: none;
      border-color: #f5576c;
      box-shadow: 0 0 0 3px rgba(245, 87, 108, 0.1);
    }
    
    .input-icon {
      position: absolute;
      left: 1rem;
      top: 2.2rem;
      color: #f5576c;
      font-size: 1.1rem;
    }
    
    .category-cards {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .category-card {
      padding: 1rem;
      border: 2px solid #e1e8ed;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-align: center;
      background: white;
    }
    
    .category-card:hover {
      border-color: #f5576c;
      transform: translateY(-2px);
    }
    
    .category-card.selected {
      border-color: #f5576c;
      background: #fff5f5;
    }
    
    .category-icon {
      font-size: 2rem;
      margin-bottom: 0.5rem;
      color: #f5576c;
    }
    
    .category-title {
      font-weight: 600;
      color: #333;
      font-size: 0.9rem;
    }
    
    .budget-input-group {
      position: relative;
    }
    
    .currency-symbol {
      position: absolute;
      left: 1rem;
      top: 2.2rem;
      color: #11998e;
      font-size: 1.2rem;
      font-weight: 600;
    }
    
    .budget-input {
      padding-left: 2.5rem !important;
    }
    
    .deadline-input {
      color: #666;
    }
    
    .submit-btn {
      width: 100%;
      padding: 1rem;
      background: linear-gradient(45deg, #f093fb, #f5576c);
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
      margin-top: 1rem;
    }
    
    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(245, 87, 108, 0.3);
    }
    
    .submit-btn:active {
      transform: translateY(0);
    }
    
    .back-link {
      text-align: center;
      margin-top: 1.5rem;
    }
    
    .back-link a {
      color: #f5576c;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .back-link a:hover {
      color: #f093fb;
      text-decoration: underline;
    }
    
    .form-tips {
      background: #f8f9fa;
      border-radius: 12px;
      padding: 1rem;
      margin-bottom: 2rem;
      border-left: 4px solid #f5576c;
    }
    
    .tips-title {
      font-weight: 600;
      color: #333;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .tips-list {
      font-size: 0.9rem;
      color: #666;
      line-height: 1.5;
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
    @media (max-width: 768px) {
      .post-task-container {
        margin: 1rem;
        padding: 2rem;
      }
      
      .form-row {
        grid-template-columns: 1fr;
      }
      
      .form-group.full-width {
        grid-column: span 1;
      }
      
      .category-cards {
        grid-template-columns: 1fr;
      }
      
      .page-title {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="post-task-container">
    <!-- Header Section -->
    <div class="header-section">
      <div class="logo">
        <i class="fas fa-plus-circle"></i>
      </div>
      <h1 class="page-title">Post a New Task</h1>
      <p class="subtitle">Get the help you need by posting your task. Connect with skilled professionals in your area!</p>
    </div>

    <!-- Tips Section -->
    <div class="form-tips">
      <div class="tips-title">
        <i class="fas fa-lightbulb"></i>
        Tips for a successful task posting:
      </div>
      <div class="tips-list">
        • Be specific about what you need done<br>
        • Set a fair budget based on the complexity<br>
        • Provide clear location and deadline information<br>
        • Choose the most appropriate category
      </div>
    </div>

    <!-- Post Task Form -->
    <form method="post" id="postTaskForm">
      <!-- Task Title -->
      <div class="form-group">
        <label class="form-label" for="title">
          <i class="fas fa-heading"></i> Task Title
        </label>
        <div style="position: relative;">
          <i class="fas fa-heading input-icon"></i>
          <input 
            id="title"
            name="title" 
            type="text" 
            class="form-input"
            placeholder="What do you need help with?" 
            required
          >
        </div>
      </div>

      <!-- Task Description -->
      <div class="form-group">
        <label class="form-label" for="desc">
          <i class="fas fa-align-left"></i> Task Description
        </label>
        <div style="position: relative;">
          <i class="fas fa-align-left input-icon"></i>
          <textarea 
            id="desc"
            name="desc" 
            class="form-textarea"
            placeholder="Provide detailed information about your task, including any specific requirements or preferences..."
            required
          ></textarea>
        </div>
      </div>

      <!-- Budget and Deadline Row -->
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="budget">
            <i class="fas fa-dollar-sign"></i> Budget
          </label>
          <div class="budget-input-group">
            <span class="currency-symbol">$</span>
            <input 
              id="budget"
              name="budget" 
              type="number" 
              class="form-input budget-input"
              placeholder="Enter your budget"
              min="1"
              step="0.01"
              required
            >
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="deadline">
            <i class="fas fa-calendar-alt"></i> Deadline
          </label>
          <div style="position: relative;">
            <i class="fas fa-calendar-alt input-icon"></i>
            <input 
              id="deadline"
              name="deadline" 
              type="date" 
              class="form-input deadline-input"
              min="<?= date('Y-m-d') ?>"
              required
            >
          </div>
        </div>
      </div>

      <!-- Location -->
      <div class="form-group">
        <label class="form-label" for="location">
          <i class="fas fa-map-marker-alt"></i> Location
        </label>
        <div style="position: relative;">
          <i class="fas fa-map-marker-alt input-icon"></i>
          <input 
            id="location"
            name="location" 
            type="text" 
            class="form-input"
            placeholder="Where should the task be completed?" 
            required
          >
        </div>
      </div>

      <!-- Category Selection -->
      <div class="form-group">
        <label class="form-label">
          <i class="fas fa-tags"></i> Category
        </label>
        <div class="category-cards">
          <div class="category-card" onclick="selectCategory('Cleaning', this)">
            <div class="category-icon">
              <i class="fas fa-broom"></i>
            </div>
            <div class="category-title">Cleaning</div>
          </div>
          <div class="category-card" onclick="selectCategory('Delivery', this)">
            <div class="category-icon">
              <i class="fas fa-truck"></i>
            </div>
            <div class="category-title">Delivery</div>
          </div>
          <div class="category-card" onclick="selectCategory('Repair', this)">
            <div class="category-icon">
              <i class="fas fa-wrench"></i>
            </div>
            <div class="category-title">Repair</div>
          </div>
        </div>
        <input type="hidden" name="category" id="category" value="Cleaning" required>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="submit-btn" id="submitBtn">
        <i class="fas fa-rocket"></i>
        <span>Post My Task</span>
      </button>
    </form>

    <!-- Back Link -->
    <div class="back-link">
      <a href="dashboard.php">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
      </a>
    </div>
  </div>

  <script>
    // Category selection functionality
    function selectCategory(category, element) {
      // Remove selected class from all cards
      document.querySelectorAll('.category-card').forEach(card => {
        card.classList.remove('selected');
      });
      
      // Add selected class to clicked card
      element.classList.add('selected');
      
      // Update hidden input
      document.getElementById('category').value = category;
    }

    // Set default category selection
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelector('.category-card').classList.add('selected');
      
      // Set minimum date to today
      const today = new Date().toISOString().split('T')[0];
      document.getElementById('deadline').setAttribute('min', today);
    });

    // Enhanced form handling
    document.getElementById('postTaskForm').addEventListener('submit', function(e) {
      const btn = document.getElementById('submitBtn');
      const btnText = btn.querySelector('span');
      
      // Validate form
      const title = document.getElementById('title').value.trim();
      const desc = document.getElementById('desc').value.trim();
      const budget = document.getElementById('budget').value;
      const deadline = document.getElementById('deadline').value;
      const location = document.getElementById('location').value.trim();
      
      if (!title || !desc || !budget || !deadline || !location) {
        alert('Please fill in all required fields');
        return false;
      }
      
      if (budget < 1) {
        alert('Budget must be at least $1');
        return false;
      }
      
      // Add loading state
      btnText.innerHTML = '<div class="loading"></div> Posting Task...';
      btn.disabled = true;
      
      // Re-enable after 3 seconds if still on page
      setTimeout(() => {
        btnText.innerHTML = 'Post My Task';
        btn.disabled = false;
      }, 3000);
    });

    // Add smooth focus transitions
    document.querySelectorAll('.form-input, .form-textarea').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.02)';
        this.parentElement.style.transition = 'transform 0.2s ease';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
      });
    });

    // Auto-resize textarea
    document.getElementById('desc').addEventListener('input', function() {
      this.style.height = 'auto';
      this.style.height = this.scrollHeight + 'px';
    });

    // Budget formatting
    document.getElementById('budget').addEventListener('input', function() {
      let value = this.value;
      if (value && !isNaN(value)) {
        // Format to 2 decimal places when user moves away
        this.addEventListener('blur', function() {
          if (this.value) {
            this.value = parseFloat(this.value).toFixed(2);
          }
        }, { once: true });
      }
    });
  </script>
</body>
</html>
