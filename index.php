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
  <title>BuildNest - Dashboard</title>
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
    
    /* Header */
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
    
    /* Welcome Banner */
    .welcome-banner {
      background: linear-gradient(135deg, #2563eb 0%, #0f2b63 100%);
      color: white;
      padding: 2rem;
      border-radius: 2rem;
      margin: 2rem 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .welcome-text h2 {
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }
    .welcome-text p {
      font-size: 1.1rem;
      opacity: 0.9;
    }
    .welcome-stats {
      display: flex;
      gap: 2rem;
    }
    .stat-item {
      text-align: center;
    }
    .stat-number {
      font-size: 2rem;
      font-weight: 700;
    }
    .stat-label {
      font-size: 0.9rem;
      opacity: 0.8;
    }
    
    /* Main Content */
    .hero {
      padding: 2rem 0;
    }
    h1 {
      font-size: 3.2rem;
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 1.5rem;
    }
    .subhead {
      font-size: 1.3rem;
      color: #334155;
      max-width: 700px;
      margin-bottom: 3rem;
    }
    .badges {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      margin: 2rem 0;
    }
    .badge {
      background: #dbeafe;
      color: #1e40af;
      padding: 0.5rem 1.2rem;
      border-radius: 40px;
      font-weight: 500;
      font-size: 1rem;
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin: 4rem 0;
    }
    .card {
      background: white;
      border-radius: 2rem;
      padding: 2rem;
      box-shadow: 0 10px 25px rgba(0,0,0,0.03);
      transition: transform 0.2s;
      border: 1px solid #eef2f6;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 30px rgba(37,99,235,0.1);
    }
    .card i {
      font-size: 2.5rem;
      color: #2563eb;
      margin-bottom: 1.5rem;
    }
    .card h3 {
      font-size: 1.8rem;
      margin-bottom: 1rem;
    }
    .card p {
      color: #475569;
      font-size: 1.1rem;
    }
    .highlight {
      background: #e6f0ff;
      border-radius: 2rem;
      padding: 2.5rem;
      margin: 3rem 0;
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
          <a href="dashboard.php" class="active">Home</a>
          <a href="features.php">Features</a>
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
    <!-- Welcome Banner with User Info -->
    <div class="welcome-banner">
      <div class="welcome-text">
        <h2>Welcome back, <?php echo htmlspecialchars($username); ?>! 👋</h2>
        <p>You have successfully logged in to your BuildNest dashboard.</p>
      </div>
      <div class="welcome-stats">
        <div class="stat-item">
          <div class="stat-number">5</div>
          <div class="stat-label">Projects</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">12</div>
          <div class="stat-label">Tasks</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">3</div>
          <div class="stat-label">Teams</div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
      <a href="#" class="action-btn">
        <i class="fas fa-plus-circle"></i> New Project
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-tasks"></i> My Tasks
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-users"></i> Team Chat
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-calendar"></i> Calendar
      </a>
    </div>

    <!-- Original BuildNest Hero Section -->
    <section class="hero">
      <h1>build smarter,<br>together.</h1>
      <p class="subhead">welcome to your new digital workspace — where ideas become blueprints and teams build seamlessly.</p>
      
      <div class="badges">
        <span class="badge"><i class="far fa-clock"></i> realtime sync</span>
        <span class="badge"><i class="fas fa-users"></i> team first</span>
        <span class="badge"><i class="fas fa-chart-line"></i> analytics</span>
      </div>
    </section>

    <div class="feature-grid">
      <div class="card">
        <i class="fas fa-bolt"></i>
        <h3>lightning fast</h3>
        <p>optimized edge delivery and instant updates — zero waiting.</p>
      </div>
      <div class="card">
        <i class="fas fa-shield-alt"></i>
        <h3>enterprise ready</h3>
        <p>audit logs, SSO, and granular permissions. safe by default.</p>
      </div>
      <div class="card">
        <i class="fas fa-puzzle-piece"></i>
        <h3>integrations</h3>
        <p>connect Slack, GitHub, Figma and more. all in one place.</p>
      </div>
    </div>

    <div class="highlight">
      <h2 style="margin-bottom: 1rem;">🚀 designed for modern teams</h2>
      <p style="font-size: 1.2rem;">join thousands of companies that ship faster and break less. start on the <strong>homepage</strong> and explore.</p>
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