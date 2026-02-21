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
  <title>BuildNest - About Us</title>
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
    
    /* About Page Specific Styles */
    .about-header {
      text-align: center;
      margin: 3rem 0 2rem;
    }
    .about-header h1 {
      font-size: 3.5rem;
      margin-bottom: 1rem;
      background: linear-gradient(135deg, #2563eb, #0f2b63);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .about-header p {
      font-size: 1.3rem;
      color: #475569;
      max-width: 700px;
      margin: 0 auto;
    }
    
    .mission-section {
      background: white;
      border-radius: 2.5rem;
      padding: 3rem;
      margin: 3rem 0;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      border: 1px solid #eef2f6;
    }
    .mission-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
    }
    .mission-content h2 {
      font-size: 2.2rem;
      margin-bottom: 1.5rem;
      color: #0f172a;
    }
    .mission-content p {
      font-size: 1.2rem;
      color: #475569;
      line-height: 1.7;
      margin-bottom: 2rem;
    }
    .stats {
      display: flex;
      gap: 2rem;
      margin-top: 2rem;
    }
    .stat {
      text-align: center;
    }
    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      color: #2563eb;
    }
    .stat-label {
      color: #64748b;
      font-size: 1rem;
    }
    .mission-image {
      background: linear-gradient(135deg, #e6f0ff, #dbeafe);
      border-radius: 2rem;
      padding: 2rem;
      text-align: center;
    }
    .mission-image i {
      font-size: 8rem;
      color: #2563eb;
      opacity: 0.8;
    }
    
    .values-section {
      margin: 4rem 0;
    }
    .values-section h2 {
      text-align: center;
      font-size: 2.5rem;
      margin-bottom: 3rem;
    }
    .values-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
    }
    .value-card {
      background: white;
      padding: 2.5rem 2rem;
      border-radius: 2rem;
      text-align: center;
      transition: transform 0.3s;
      border: 1px solid #eef2f6;
    }
    .value-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 30px rgba(37,99,235,0.1);
    }
    .value-card i {
      font-size: 3rem;
      color: #2563eb;
      margin-bottom: 1.5rem;
    }
    .value-card h3 {
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }
    .value-card p {
      color: #64748b;
      line-height: 1.6;
    }
    
    .team-section {
      margin: 4rem 0;
    }
    .team-section h2 {
      text-align: center;
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }
    .team-subhead {
      text-align: center;
      color: #64748b;
      font-size: 1.2rem;
      margin-bottom: 3rem;
    }
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
    }
    .team-card {
      background: white;
      border-radius: 2rem;
      padding: 2rem;
      text-align: center;
      border: 1px solid #eef2f6;
      transition: all 0.3s;
    }
    .team-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 25px rgba(37,99,235,0.1);
    }
    .team-avatar {
      width: 120px;
      height: 120px;
      background: linear-gradient(135deg, #2563eb, #0f2b63);
      border-radius: 50%;
      margin: 0 auto 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 3rem;
      font-weight: bold;
    }
    .team-card h3 {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }
    .team-role {
      color: #2563eb;
      font-weight: 600;
      margin-bottom: 1rem;
    }
    .team-bio {
      color: #64748b;
      line-height: 1.6;
    }
    
    .cta-section {
      background: linear-gradient(135deg, #2563eb, #0f2b63);
      color: white;
      border-radius: 2.5rem;
      padding: 4rem;
      text-align: center;
      margin: 4rem 0;
    }
    .cta-section h2 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }
    .cta-section p {
      font-size: 1.2rem;
      margin-bottom: 2rem;
      opacity: 0.9;
    }
    .cta-button {
      display: inline-block;
      background: white;
      color: #2563eb;
      padding: 1rem 2.5rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.2rem;
      transition: transform 0.3s;
    }
    .cta-button:hover {
      transform: scale(1.05);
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
          <a href="features.php">Features</a>
          <a href="functionality.php">Functionality</a>
          <a href="about.php" class="active">About Us</a>
          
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
        <i class="fas fa-heart"></i>
        <h3>Thanks for being part of our journey, <strong><?php echo htmlspecialchars($username); ?></strong>! Learn more about who we are.</h3>
      </div>
      <div>
        <span class="badge" style="background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: 40px;">
          <i class="fas fa-calendar"></i> Member since <?php echo date('M Y', strtotime($user['created_at'] ?? 'now')); ?>
        </span>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
      <a href="#" class="action-btn">
        <i class="fas fa-bullhorn"></i> Our Story
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-handshake"></i> Careers
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-newspaper"></i> Blog
      </a>
      <a href="#" class="action-btn">
        <i class="fas fa-envelope"></i> Contact
      </a>
    </div>

    <!-- About Header -->
    <div class="about-header">
      <h1>About BuildNest</h1>
      <p>We're on a mission to transform how teams build digital products</p>
    </div>

    <!-- Mission Section -->
    <div class="mission-section">
      <div class="mission-grid">
        <div class="mission-content">
          <h2>Our Mission</h2>
          <p>BuildNest was founded in 2024 with a simple idea: make professional-grade development tools accessible to every team, regardless of size or budget. We believe that great software should be built collaboratively, with joy and without friction.</p>
          <p>Today, we're proud to serve thousands of teams worldwide, from ambitious startups to established enterprises, helping them ship better products faster.</p>
          <div class="stats">
            <div class="stat">
              <div class="stat-number">10K+</div>
              <div class="stat-label">Teams</div>
            </div>
            <div class="stat">
              <div class="stat-number">50K+</div>
              <div class="stat-label">Projects</div>
            </div>
            <div class="stat">
              <div class="stat-number">99.9%</div>
              <div class="stat-label">Uptime</div>
            </div>
          </div>
        </div>
        <div class="mission-image">
          <i class="fas fa-rocket"></i>
        </div>
      </div>
    </div>

    <!-- Values Section -->
    <div class="values-section">
      <h2>Our Core Values</h2>
      <div class="values-grid">
        <div class="value-card">
          <i class="fas fa-users"></i>
          <h3>User First</h3>
          <p>Every decision starts with our users. We build features that matter, not just what's trendy.</p>
        </div>
        <div class="value-card">
          <i class="fas fa-lightbulb"></i>
          <h3>Innovation</h3>
          <p>We're not afraid to challenge conventions and try new approaches to old problems.</p>
        </div>
        <div class="value-card">
          <i class="fas fa-hand-holding-heart"></i>
          <h3>Transparency</h3>
          <p>Open communication, honest feedback, and clear pricing — no surprises.</p>
        </div>
        <div class="value-card">
          <i class="fas fa-leaf"></i>
          <h3>Sustainability</h3>
          <p>Building for the long term, with responsible practices and lasting relationships.</p>
        </div>
      </div>
    </div>

    <!-- Team Section -->
    <div class="team-section">
      <h2>Meet the Team</h2>
      <p class="team-subhead">The passionate people behind BuildNest</p>
      <div class="team-grid">
        <div class="team-card">
          <div class="team-avatar">👩‍💻</div>
          <h3>Sarah Chen</h3>
          <div class="team-role">CEO & Co-founder</div>
          <p class="team-bio">Former engineering lead with a passion for building products that matter.</p>
        </div>
        <div class="team-card">
          <div class="team-avatar">👨‍💻</div>
          <h3>Marcus Rodriguez</h3>
          <div class="team-role">CTO & Co-founder</div>
          <p class="team-bio">Cloud architecture expert who loves solving complex scalability challenges.</p>
        </div>
        <div class="team-card">
          <div class="team-avatar">👩‍🎨</div>
          <h3>Priya Patel</h3>
          <div class="team-role">Head of Design</div>
          <p class="team-bio">Creating beautiful, intuitive interfaces that users actually enjoy using.</p>
        </div>
        <div class="team-card">
          <div class="team-avatar">👨‍🔧</div>
          <h3>James Wilson</h3>
          <div class="team-role">Engineering Lead</div>
          <p class="team-bio">Full-stack developer with a knack for building robust, scalable systems.</p>
        </div>
      </div>
    </div>

    <!-- CTA Section -->
    <div class="cta-section">
      <h2>Join us in shaping the future</h2>
      <p>We're always looking for talented people to join our team</p>
      <a href="#" class="cta-button">View Open Positions</a>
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