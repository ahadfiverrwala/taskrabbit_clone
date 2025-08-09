<?php
session_start();
if (!isset($_SESSION['user'])) die("Login required");
$conn = new mysqli("localhost", "uccum1oo9ko4y", "ahad@server", "dbciot0araxgoh");
$user = $_SESSION['user'];
$isWorker = $user['role'] === 'worker';

if ($isWorker) {
  // Available tasks for workers
  $tasks = $conn->query("SELECT t.*, u.name as posted_by FROM tasks t JOIN users u ON t.user_id = u.id WHERE t.id NOT IN (SELECT task_id FROM applications WHERE worker_id = " . $user['id'] . ")");
  // Applied tasks for workers
  $appliedTasks = $conn->query("SELECT t.*, u.name as posted_by, a.applied_at, a.status as application_status FROM tasks t JOIN users u ON t.user_id = u.id JOIN applications a ON t.id = a.task_id WHERE a.worker_id = " . $user['id']);
} else {
  // Posted tasks for users
  $tasks = $conn->query("SELECT * FROM tasks WHERE user_id=" . $user['id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - TaskRabbit Pro</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      line-height: 1.6;
    }
    
    /* Header Styles */
    .header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      box-shadow: 0 2px 20px rgba(0,0,0,0.1);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    
    .header-content {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 2rem;
    }
    
    .logo-section {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    
    .logo {
      font-size: 1.8rem;
      color: #667eea;
      text-decoration: none;
    }
    
    .user-info {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
    
    .welcome-text {
      font-size: 1.2rem;
      font-weight: 600;
      color: #333;
    }
    
    .user-role {
      font-size: 0.9rem;
      color: #667eea;
      background: #f0f0ff;
      padding: 2px 8px;
      border-radius: 12px;
      margin-top: 2px;
    }
    
    .header-buttons {
      display: flex;
      gap: 1rem;
      align-items: center;
    }
    
    .btn {
      padding: 10px 20px;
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
    .btn-danger { background: linear-gradient(45deg, #fd79a8, #e84393); color: white; }
    
    .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
    
    /* Main Content */
    .main-content {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
    }
    
    /* Section Styles */
    .dashboard-section {
      margin-bottom: 3rem;
    }
    
    .section-header {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 2rem;
    }
    
    .section-title {
      font-size: 2rem;
      font-weight: 700;
      color: #333;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .section-count {
      background: linear-gradient(45deg, #667eea, #764ba2);
      color: white;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 1rem;
      font-weight: 600;
    }
    
    /* Task Cards Grid */
    .tasks-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
      gap: 2rem;
    }
    
    /* Task Card Styles */
    .task-card {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      border: 1px solid #f0f0f0;
      position: relative;
      overflow: hidden;
    }
    
    .task-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .applied-task {
      border-left: 6px solid #28a745;
      background: linear-gradient(135deg, #f8fff8 0%, #f0fff0 100%);
    }
    
    .task-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1.5rem;
    }
    
    .task-title {
      font-size: 1.4rem;
      font-weight: 700;
      color: #333;
      margin: 0;
      line-height: 1.3;
    }
    
    .task-budget {
      background: linear-gradient(45deg, #11998e, #38ef7d);
      color: white;
      padding: 10px 20px;
      border-radius: 25px;
      font-weight: 700;
      font-size: 1.2rem;
      box-shadow: 0 4px 15px rgba(17, 153, 142, 0.3);
    }
    
    .task-meta {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin: 1.5rem 0;
      font-size: 0.9rem;
      color: #666;
    }
    
    .meta-item {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .meta-item i {
      color: #667eea;
      width: 16px;
    }
    
    .task-description {
      color: #555;
      margin-bottom: 2rem;
      line-height: 1.6;
      font-size: 1rem;
    }
    
    .task-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 1rem;
      border-top: 1px solid #f0f0f0;
    }
    
    /* Status Badges */
    .status-badge {
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .status-pending { background: #fff3cd; color: #856404; }
    .status-accepted { background: #d4edda; color: #155724; }
    .status-rejected { background: #f8d7da; color: #721c24; }
    .status-in-progress { background: #cce5ff; color: #004085; }
    .status-completed { background: #d1ecf1; color: #0c5460; }
    
    /* Form Styles */
    .task-form {
      display: flex;
      gap: 1rem;
      align-items: center;
      flex-wrap: wrap;
    }
    
    .form-select {
      padding: 10px 15px;
      border: 2px solid #e1e8ed;
      border-radius: 12px;
      background: white;
      font-size: 0.9rem;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .form-select:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      color: #666;
    }
    
    .empty-icon {
      font-size: 4rem;
      color: #ddd;
      margin-bottom: 1rem;
    }
    
    .empty-text {
      font-size: 1.2rem;
      margin-bottom: 0.5rem;
    }
    
    .empty-subtext {
      color: #999;
    }
    
    /* Loading Animation */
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
      .header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
      }
      
      .main-content {
        padding: 1rem;
      }
      
      .tasks-grid {
        grid-template-columns: 1fr;
      }
      
      .task-meta {
        grid-template-columns: 1fr;
      }
      
      .task-footer {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="header-content">
      <div class="logo-section">
        <a href="index.php" class="logo">
          <i class="fas fa-tasks"></i> TaskRabbit Pro
        </a>
        <div class="user-info">
          <div class="welcome-text">Welcome back, <?= htmlspecialchars($user['name']) ?>!</div>
          <div class="user-role">
            <i class="fas fa-<?= $isWorker ? 'tools' : 'user-tie' ?>"></i>
            <?= $isWorker ? 'Service Provider' : 'Task Poster' ?>
          </div>
        </div>
      </div>
      
      <div class="header-buttons">
        <?php if (!$isWorker): ?>
          <a href="post_task.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Post New Task
          </a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-danger">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <div class="main-content">
    <?php if ($isWorker): ?>
      <!-- Applied Tasks Section for Workers -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">
            <i class="fas fa-clipboard-check"></i> My Applications
          </h2>
          <div class="section-count"><?= $appliedTasks->num_rows ?></div>
        </div>
        
        <?php if ($appliedTasks->num_rows > 0): ?>
          <div class="tasks-grid">
            <?php while($row = $appliedTasks->fetch_assoc()): ?>
              <div class="task-card applied-task">
                <div class="task-header">
                  <h3 class="task-title"><?= htmlspecialchars($row['title']) ?></h3>
                  <div class="task-budget">$<?= $row['budget'] ?></div>
                </div>
                
                <div class="task-meta">
                  <div class="meta-item">
                    <i class="fas fa-user"></i>
                    <span><?= htmlspecialchars($row['posted_by']) ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?= htmlspecialchars($row['location']) ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span><?= date('M d, Y', strtotime($row['deadline'])) ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span>Applied: <?= date('M d', strtotime($row['applied_at'])) ?></span>
                  </div>
                </div>
                
                <p class="task-description"><?= htmlspecialchars($row['description']) ?></p>
                
                <div class="task-footer">
                  <div class="status-badge status-<?= $row['application_status'] ?>">
                    <i class="fas fa-<?= $row['application_status'] === 'accepted' ? 'check-circle' : ($row['application_status'] === 'rejected' ? 'times-circle' : 'clock') ?>"></i>
                    <?= ucfirst($row['application_status']) ?>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-clipboard"></i></div>
            <div class="empty-text">No Applications Yet</div>
            <div class="empty-subtext">Start browsing available tasks below to begin earning!</div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Available Tasks Section for Workers -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">
            <i class="fas fa-briefcase"></i> Available Tasks
          </h2>
          <div class="section-count"><?= $tasks->num_rows ?></div>
        </div>
        
        <?php if ($tasks->num_rows > 0): ?>
          <div class="tasks-grid">
            <?php while($row = $tasks->fetch_assoc()): ?>
              <div class="task-card">
                <div class="task-header">
                  <h3 class="task-title"><?= htmlspecialchars($row['title']) ?></h3>
                  <div class="task-budget">$<?= $row['budget'] ?></div>
                </div>
                
                <div class="task-meta">
                  <div class="meta-item">
                    <i class="fas fa-user"></i>
                    <span><?= htmlspecialchars($row['posted_by']) ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?= htmlspecialchars($row['location']) ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span><?= date('M d, Y', strtotime($row['deadline'])) ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-tag"></i>
                    <span><?= $row['category'] ?></span>
                  </div>
                </div>
                
                <p class="task-description"><?= htmlspecialchars($row['description']) ?></p>
                
                <div class="task-footer">
                  <div class="status-badge status-pending">
                    <i class="fas fa-circle"></i> Available
                  </div>
                  <form method="post" action="apply_task.php" style="margin: 0;">
                    <input type="hidden" name="task_id" value="<?= $row['id'] ?>">
                    <button type="submit" class="btn btn-secondary">
                      <i class="fas fa-paper-plane"></i> Apply Now
                    </button>
                  </form>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-search"></i></div>
            <div class="empty-text">No New Tasks Available</div>
            <div class="empty-subtext">Check back later for new opportunities!</div>
          </div>
        <?php endif; ?>
      </div>

    <?php else: ?>
      <!-- Posted Tasks Section for Users -->
      <div class="dashboard-section">
        <div class="section-header">
          <h2 class="section-title">
            <i class="fas fa-list-alt"></i> My Posted Tasks
          </h2>
          <div class="section-count"><?= $tasks->num_rows ?></div>
        </div>
        
        <?php if ($tasks->num_rows > 0): ?>
          <div class="tasks-grid">
            <?php while($row = $tasks->fetch_assoc()): ?>
              <div class="task-card">
                <div class="task-header">
                  <h3 class="task-title"><?= htmlspecialchars($row['title']) ?></h3>
                  <div class="task-budget">$<?= $row['budget'] ?></div>
                </div>
                
                <div class="task-meta">
                  <div class="meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?= htmlspecialchars($row['location']) ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span><?= date('M d, Y', strtotime($row['deadline'])) ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-tag"></i>
                    <span><?= $row['category'] ?></span>
                  </div>
                  <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span>Posted: <?= date('M d', strtotime($row['created_at'] ?? 'now')) ?></span>
                  </div>
                </div>
                
                <p class="task-description"><?= htmlspecialchars($row['description']) ?></p>
                
                <div class="task-footer">
                  <div class="status-badge status-<?= strtolower(str_replace(' ', '-', $row['status'])) ?>">
                    <i class="fas fa-<?= $row['status'] === 'Completed' ? 'check-circle' : ($row['status'] === 'In Progress' ? 'play-circle' : 'clock') ?>"></i>
                    <?= $row['status'] ?>
                  </div>
                  <form method="post" action="update_status.php" class="task-form">
                    <input type="hidden" name="task_id" value="<?= $row['id'] ?>">
                    <select name="status" class="form-select">
                      <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                      <option value="In Progress" <?= $row['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                      <option value="Completed" <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
                    </select>
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-sync-alt"></i> Update
                    </button>
                  </form>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-plus-circle"></i></div>
            <div class="empty-text">No Tasks Posted Yet</div>
            <div class="empty-subtext">Start by posting your first task to get help with your projects!</div>
            <a href="post_task.php" class="btn btn-primary" style="margin-top: 1rem;">
              <i class="fas fa-plus"></i> Post Your First Task
            </a>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <script>
    // Enhanced dashboard functionality
    document.addEventListener('DOMContentLoaded', function() {
      // Add loading states to all form submissions
      document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
          const btn = this.querySelector('button[type="submit"]');
          if (btn) {
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<div class="loading"></div> Processing...';
            btn.disabled = true;
            
            // Reset after 3 seconds if still on page
            setTimeout(() => {
              btn.innerHTML = originalHTML;
              btn.disabled = false;
            }, 3000);
          }
        });
      });

      // Add hover effects to task cards
      document.querySelectorAll('.task-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
          this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
          this.style.transform = 'translateY(0) scale(1)';
        });
      });

      // Animate cards on load
      const cards = document.querySelectorAll('.task-card');
      cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        setTimeout(() => {
          card.style.transition = 'all 0.6s ease';
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, index * 100);
      });
    });
  </script>
</body>
</html>
