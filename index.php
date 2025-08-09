<?php
session_start();
$conn = new mysqli("localhost", "uccum1oo9ko4y", "ahad@server", "dbciot0araxgoh");
$tasks = $conn->query("SELECT * FROM tasks");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TaskRabbit Pro - Find & Hire Skilled Workers</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      line-height: 1.6; 
      color: #333;
    }
    
    /* Header Styles */
    .navbar {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 1rem 0;
      box-shadow: 0 2px 20px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    
    .nav-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 2rem;
    }
    
    .logo {
      font-size: 2rem;
      font-weight: bold;
      color: #667eea;
      text-decoration: none;
    }
    
    .nav-buttons {
      display: flex;
      gap: 1rem;
    }
    
    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
      font-size: 14px;
    }
    
    .btn-primary { background: linear-gradient(45deg, #667eea, #764ba2); color: white; }
    .btn-secondary { background: linear-gradient(45deg, #11998e, #38ef7d); color: white; }
    .btn-warning { background: linear-gradient(45deg, #f093fb, #f5576c); color: white; }
    .btn-outline { background: transparent; color: #667eea; border: 2px solid #667eea; }
    
    .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
    
    /* Hero Section */
    .hero {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 4rem 0;
      text-align: center;
    }
    
    .hero-content {
      max-width: 800px;
      margin: 0 auto;
      padding: 0 2rem;
    }
    
    .hero h1 {
      font-size: 3.5rem;
      margin-bottom: 1rem;
      font-weight: 700;
    }
    
    .hero p {
      font-size: 1.3rem;
      margin-bottom: 2rem;
      opacity: 0.9;
    }
    
    /* Main Content */
    .main-content {
      max-width: 1200px;
      margin: 0 auto;
      padding: 3rem 2rem;
    }
    
    /* Filters Section */
    .filters-section {
      background: white;
      padding: 2rem;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      margin-bottom: 3rem;
    }
    
    .filters-title {
      font-size: 1.5rem;
      margin-bottom: 1rem;
      color: #333;
      font-weight: 600;
    }
    
    .filters-row {
      display: flex;
      gap: 1rem;
      align-items: center;
      flex-wrap: wrap;
    }
    
    .filter-select {
      padding: 12px 16px;
      border: 2px solid #e1e8ed;
      border-radius: 10px;
      font-size: 14px;
      background: white;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .filter-select:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    /* Task Cards */
    .tasks-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 2rem;
    }
    
    .task-card {
      background: white;
      border-radius: 15px;
      padding: 2rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      border: 1px solid #f0f0f0;
    }
    
    .task-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .task-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1rem;
    }
    
    .task-title {
      font-size: 1.3rem;
      font-weight: 600;
      color: #333;
      margin: 0;
    }
    
    .task-budget {
      background: linear-gradient(45deg, #11998e, #38ef7d);
      color: white;
      padding: 8px 16px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 1.1rem;
    }
    
    .task-meta {
      display: flex;
      gap: 1rem;
      margin: 1rem 0;
      font-size: 0.9rem;
      color: #666;
    }
    
    .task-meta i {
      color: #667eea;
      width: 16px;
    }
    
    .task-description {
      color: #555;
      margin-bottom: 1.5rem;
      line-height: 1.6;
    }
    
    .task-category {
      display: inline-block;
      padding: 6px 12px;
      background: #f8f9fa;
      color: #667eea;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 500;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
      .nav-container { flex-direction: column; gap: 1rem; }
      .hero h1 { font-size: 2.5rem; }
      .hero p { font-size: 1.1rem; }
      .tasks-grid { grid-template-columns: 1fr; }
      .filters-row { flex-direction: column; width: 100%; }
      .filter-select { width: 100%; }
    }
    
    /* Loading Animation */
    .loading {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid #f3f3f3;
      border-top: 3px solid #667eea;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav class="navbar">
    <div class="nav-container">
      <a href="index.php" class="logo">
        <i class="fas fa-tasks"></i> TaskRabbit Pro
      </a>
      <div class="nav-buttons">
        <a href="signup.php" class="btn btn-primary">
          <i class="fas fa-user-plus"></i> Sign Up
        </a>
        <a href="login.php" class="btn btn-secondary">
          <i class="fas fa-sign-in-alt"></i> Login
        </a>
        <a href="post_task.php" class="btn btn-warning">
          <i class="fas fa-plus"></i> Post Task
        </a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1><i class="fas fa-handshake"></i> Get Things Done</h1>
      <p>Connect with skilled professionals in your area. From cleaning to delivery, repairs to assembly - we've got you covered!</p>
    </div>
  </section>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Filters Section -->
    <div class="filters-section">
      <h2 class="filters-title"><i class="fas fa-filter"></i> Find Your Perfect Task</h2>
      <div class="filters-row">
        <label for="category-filter"><i class="fas fa-tags"></i> Filter by Category:</label>
        <select id="category-filter" class="filter-select" onchange="filterTasks(this.value)">
          <option value="">🌟 All Categories</option>
          <option value="Cleaning">🧹 Cleaning</option>
          <option value="Delivery">🚚 Delivery</option>
          <option value="Repair">🔧 Repair</option>
        </select>
        <div style="margin-left: auto;">
          <span id="task-count" style="color: #667eea; font-weight: 600;"></span>
        </div>
      </div>
    </div>

    <!-- Tasks Grid -->
    <div class="tasks-grid" id="task-list">
      <?php while($row = $tasks->fetch_assoc()): ?>
        <div class="task-card" data-cat="<?= $row['category'] ?>">
          <div class="task-header">
            <h3 class="task-title"><?= htmlspecialchars($row['title']) ?></h3>
            <div class="task-budget">$<?= $row['budget'] ?></div>
          </div>
          
          <div class="task-meta">
            <div><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($row['location']) ?></div>
            <div><i class="fas fa-calendar-alt"></i> <?= date('M d', strtotime($row['deadline'])) ?></div>
          </div>
          
          <p class="task-description"><?= htmlspecialchars($row['description']) ?></p>
          
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <span class="task-category">
              <?php 
                $icons = ['Cleaning' => '🧹', 'Delivery' => '🚚', 'Repair' => '🔧'];
                echo $icons[$row['category']] . ' ' . $row['category'];
              ?>
            </span>
            <span style="color: #28a745; font-weight: 600;">
              <i class="fas fa-circle" style="font-size: 8px;"></i> Available
            </span>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
<script>
  // Enhanced JavaScript with animations and better UX
  function redirectTo(file) {
    window.location.href = file;
  }
  
  function filterTasks(cat) {
    const tasks = document.querySelectorAll('.task-card');
    let visibleCount = 0;
    
    tasks.forEach(task => {
      const shouldShow = !cat || task.dataset.cat === cat;
      
      if (shouldShow) {
        task.style.display = 'block';
        task.style.animation = 'fadeInUp 0.5s ease-out';
        visibleCount++;
      } else {
        task.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(() => {
          if (!shouldShow) task.style.display = 'none';
        }, 300);
      }
    });
    
    // Update task count
    const countElement = document.getElementById('task-count');
    const categoryText = cat ? cat : 'All';
    countElement.textContent = `${visibleCount} ${categoryText} tasks found`;
  }
  
  // Initialize page
  document.addEventListener('DOMContentLoaded', function() {
    // Set initial task count
    filterTasks('');
    
    // Add loading states to buttons
    document.querySelectorAll('.btn').forEach(btn => {
      btn.addEventListener('click', function(e) {
        const originalText = this.innerHTML;
        this.innerHTML = '<div class="loading"></div> Loading...';
        
        // Reset after 2 seconds if still on page
        setTimeout(() => {
          this.innerHTML = originalText;
        }, 2000);
      });
    });
    
    // Add hover effects to task cards
    document.querySelectorAll('.task-card').forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px) scale(1.02)';
      });
      
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
      });
    });
  });
  
  // Add CSS animations dynamically
  const style = document.createElement('style');
  style.textContent = `
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes fadeOut {
      from {
        opacity: 1;
        transform: scale(1);
      }
      to {
        opacity: 0;
        transform: scale(0.95);
      }
    }
    
    .task-card {
      animation: fadeInUp 0.6s ease-out;
    }
  `;
  document.head.appendChild(style);
</script>
</body>
</html>
