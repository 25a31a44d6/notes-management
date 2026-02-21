<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user info from database
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Optional: Fetch user details from database
$query = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BuildNest - Features</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: system-ui, 'Segoe UI', Roboto, sans-serif;
    }
    body {
      background: #f8fafc;
      color: #0f172a;
    }
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    /* Header (same as homepage) */
    header {
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 0;
    }
    .logo {
      font-size: 1.8rem;
      font-weight: 700;
      background: linear-gradient(145deg, #2563eb, #0f2b63);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .nav-links {
      display: flex;
      gap: 2rem;
      align-items: center;
    }
    .nav-links a {
      text-decoration: none;
      color: #1e293b;
      font-weight: 500;
      font-size: 1.1rem;
      padding: 0.5rem 0;
      border-bottom: 2px solid transparent;
    }
    .nav-links a.active {
      border-bottom-color: #2563eb;
      color: #2563eb;
    }
    .nav-links a:hover {
      color: #2563eb;
    }
    
    /* User Menu */
    .user-menu {
      display: flex;
      align-items: center;
      gap: 1rem;
      background: #f1f5f9;
      padding: 0.5rem 1rem;
      border-radius: 40px;
      cursor: pointer;
      transition: background 0.3s;
      margin-left: 1rem;
    }
    .user-menu:hover {
      background: #e2e8f0;
    }
    .user-avatar {
      width: 35px;
      height: 35px;
      background: linear-gradient(135deg, #2563eb, #0f2b63);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 1.1rem;
    }
    .user-info {
      display: flex;
      flex-direction: column;
    }
    .user-name {
      font-weight: 600;
      color: #0f172a;
      font-size: 0.95rem;
    }
    .user-email {
      font-size: 0.8rem;
      color: #64748b;
    }
    .logout-btn {
      background: #ef4444;
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 40px;
      cursor: pointer;
      font-weight: 500;
      font-size: 0.9rem;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: background 0.3s;
    }
    .logout-btn:hover {
      background: #dc2626;
    }
    
    /* Welcome Bar */
    .welcome-bar {
      background: linear-gradient(135deg, #2563eb 0%, #0f2b63 100%);
      color: white;
      padding: 1rem 2rem;
      border-radius: 2rem;
      margin: 2rem 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .welcome-text {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .welcome-text i {
      font-size: 2rem;
    }
    .welcome-text h3 {
      font-size: 1.3rem;
      font-weight: 500;
    }
    .welcome-text strong {
      font-weight: 700;
    }
    
    h1 {
      font-size: 3rem;
      margin: 2rem 0 1rem;
    }
    .subhead {
      font-size: 1.3rem;
      color: #334155;
      max-width: 800px;
      margin-bottom: 3rem;
    }
    .feature-list {
      list-style: none;
      margin: 3rem 0;
    }
    .feature-list li {
      margin-bottom: 1.5rem;
      font-size: 1.2rem;
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .feature-list i {
      color: #2563eb;
      font-size: 1.5rem;
      width: 2rem;
    }
    .highlight-box {
      background: white;
      border-radius: 2.2rem;
      padding: 2.5rem;
      margin: 3rem 0;
      box-shadow: 0 10px 25px rgba(0,0,0,0.03);
      border: 1px solid #eef2f6;
    }
    .feature-highlights {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      margin-top: 2rem;
    }
    .highlight-item {
      flex: 1 1 200px;
      text-align: center;
      padding: 1.5rem;
      border-radius: 1.5rem;
      transition: transform 0.3s;
    }
    .highlight-item:hover {
      transform: translateY(-5px);
      background: #f8fafc;
    }
    .highlight-item i {
      font-size: 2.5rem;
      color: #2563eb;
      margin-bottom: 1rem;
    }
    .highlight-item strong {
      display: block;
      font-size: 1.2rem;
      margin-bottom: 0.5rem;
    }
    .highlight-item p {
      color: #64748b;
    }
    .feature-note {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      color: #2563eb;
      font-size: 1.1rem;
      margin-top: 2rem;
    }
    footer {
      text-align: center;
      padding: 3rem 0;
      color: #64748b;
      border-top: 1px solid #e2e8f0;
      margin-top: 3rem;
    }
    
    /* Quick Actions */
    .quick-actions {
      display: flex;
      gap: 1rem;
      margin: 2rem 0;
      flex-wrap: wrap;
    }
    .action-btn {
      background: white;
      border: 1px solid #e2e8f0;
      padding: 0.8rem 1.5rem;
      border-radius: 40px;
      text-decoration: none;
      color: #1e293b;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: all 0.3s;
    }
    .action-btn:hover {
      background: #2563eb;
      color: white;
      border-color: #2563eb;
    }
    .action-btn i {
      font-size: 1rem;
    }
  </style>
</head>
<body>
  <header>
    <div class="container">
      <nav>
        <span class="logo">BuildNest</span>
        <div class="nav-links">
          <a href="dashboard.php">Home</a>
          <a href="features.php" class="active">Features</a>
          <a href="functionality.php">Functionality</a>
          <a href="about.php">About Us</a>
          
          <!-- User Menu -->
          <div class="user-menu" onclick="toggleUserDropdown()">
            <div class="user-avatar">
              <?php echo strtoupper(substr($username, 0, 1)); ?>
            </div>
            <div class="user-info">
              <span class="user-name"><?php echo htmlspecialchars($username); ?></span>
              <span class="user-email"><?php echo htmlspecialchars($user['email'] ?? ''); ?></span>
            </div>
          </div>
          
          <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        </div>
      </nav>
    </div>
  </header>

  <main class="container">
    <!-- Welcome Bar with User Info -->
    <div class="welcome-bar">
      <div class="welcome-text">
        <i class="fas fa-star"></i>
        <h3>Welcome back, <strong><?php echo htmlspecialchars($username); ?></strong>! Explore all the amazing features BuildNest has to offer.</h3>
      </div>
      <div>
        <span class="badge" style="background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: 40px;">
          <i class="fas fa-crown"></i> Premium Member
        </span>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
      <a href="#" class="action-btn">
        <i class="fas fa-rocket"></i> Try Demo
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-book"></i> Documentation
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-video"></i> Watch Tutorial
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-headset"></i> Support
      </a>
    </div>

    <h1>everything you need, nothing you don't.</h1>
    <p class="subhead">core features that grow with you — from solo prototypes to massive enterprise portfolios.</p>
    
    <ul class="feature-list">
      <li><i class="fas fa-check-circle"></i> <strong>visual builder</strong> – drag & drop components, live preview</li>
      <li><i class="fas fa-check-circle"></i> <strong>real‑time collaboration</strong> – multi‑player editing with comments</li>
      <li><i class="fas fa-check-circle"></i> <strong>version control</strong> – infinite undo, branches, and release tags</li>
      <li><i class="fas fa-check-circle"></i> <strong>permission matrix</strong> – read, write, admin ; custom roles</li>
      <li><i class="fas fa-check-circle"></i> <strong>API first</strong> – webhooks, REST & GraphQL endpoints</li>
      <li><i class="fas fa-check-circle"></i> <strong>audit trail</strong> – full history of changes and exports</li>
    </ul>

    <div class="highlight-box">
      <h2 style="margin-bottom: 2rem;">⭐ feature highlights</h2>
      <div class="feature-highlights">
        <div class="highlight-item">
          <i class="fas fa-robot"></i>
          <strong>AI suggestions</strong>
          <p>auto-complete workflows</p>
        </div>
        <div class="highlight-item">
          <i class="fas fa-globe"></i>
          <strong>i18n ready</strong>
          <p>localize your content</p>
        </div>
        <div class="highlight-item">
          <i class="fas fa-chart-pie"></i>
          <strong>insights</strong>
          <p>usage metrics</p>
        </div>
      </div>
    </div>
    
    <div class="feature-note">
      <i class="fas fa-arrow-right"></i>
      <p>every feature is built to be modular – turn them on/off per workspace.</p>
    </div>
  </main>

  <footer>
    <div class="container">
      <p>© 2024 BuildNest. All rights reserved. | Logged in as <?php echo htmlspecialchars($username); ?></p>
    </div>
  </footer>

  <script>
    function toggleUserDropdown() {
      // You can implement a dropdown menu here if needed
      console.log('User menu clicked');
    }
  </script>
</body>
</html>