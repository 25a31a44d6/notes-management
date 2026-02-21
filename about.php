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
    
    h1 {
      font-size: 3rem;
      margin: 3rem 0 1rem;
    }
    .subhead {
      font-size: 1.3rem;
      color: #334155;
      margin-bottom: 2rem;
    }
    
    .quote-box {
      background: #e6f0ff;
      border-radius: 2.5rem;
      padding: 2.5rem;
      margin: 2rem 0 3rem;
    }
    .quote-box i {
      font-size: 2rem;
      color: #2563eb;
      opacity: 0.6;
    }
    .quote-box p {
      font-size: 1.5rem;
      font-weight: 400;
      margin: 1rem 0 0 2rem;
    }
    
    .team-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      margin: 3rem 0;
    }
    .team-card {
      background: white;
      border-radius: 2rem;
      padding: 2rem;
      flex: 1 1 200px;
      text-align: center;
      border: 1px solid #eef2f6;
    }
    .team-card i {
      font-size: 3rem;
      background: #e6f0ff;
      padding: 1rem;
      border-radius: 50%;
      color: #2563eb;
      margin-bottom: 1rem;
    }
    .team-card h4 {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }
    .team-card p {
      color: #475569;
    }
    
    .values-box {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      background: white;
      border-radius: 2rem;
      padding: 2.5rem;
      margin: 2rem 0;
    }
    .value-item {
      flex: 1 1 180px;
      text-align: center;
    }
    .value-item i {
      font-size: 2rem;
      color: #2563eb;
      margin-bottom: 0.5rem;
    }
    .value-item strong {
      font-size: 1.2rem;
      display: block;
    }
    
    .location {
      margin: 3rem 0;
      font-size: 1.2rem;
      color: #2563eb;
    }
    
    footer {
      text-align: center;
      padding: 3rem 0;
      color: #64748b;
      border-top: 1px solid #e2e8f0;
      margin-top: 3rem;
    }
  </style>
</head>
<body>
  <header>
    <div class="container">
      <nav>
        <span class="logo">BuildNest</span>
        <div class="nav-links">
          <a href="index.php">Home</a>
          <a href="features.php">Features</a>
          <a href="functionality.php">Functionality</a>
          <a href="about.php" class="active">About Us</a>
        </div>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php
      // Main page text
      $page_title = "about us · human‑centered engineering";
      $page_subhead = "we're a distributed team of designers, developers, and digital storytellers.";
    ?>
    <h1><?php echo $page_title; ?></h1>
    <p class="subhead"><?php echo $page_subhead; ?></p>

    <?php
      // Quote box content
      $quote_text = "started in 2021 to make collaborative building feel effortless. today we help over 8k teams turn ideas into reality.";
    ?>
    <div class="quote-box">
      <i class="fas fa-quote-left"></i>
      <p><?php echo $quote_text; ?></p>
    </div>

    <h2 style="margin: 2rem 0 1rem;">🍃 meet some of us</h2>
    
    <?php
      // Team members data
      $team = [
        [
          'icon' => 'fas fa-user-astronaut',
          'name' => 'alex chen',
          'role' => 'founder & product vision'
        ],
        [
          'icon' => 'fas fa-user-ninja',
          'name' => 'jordan rivera',
          'role' => 'lead architect'
        ],
        [
          'icon' => 'fas fa-user-tie',
          'name' => 'taylor kim',
          'role' => 'head of experience'
        ],
        [
          'icon' => 'fas fa-user-graduate',
          'name' => 'morgan khan',
          'role' => 'developer advocate'
        ]
      ];
    ?>
    <div class="team-grid">
      <?php foreach ($team as $member): ?>
      <div class="team-card">
        <i class="<?php echo $member['icon']; ?>"></i>
        <h4><?php echo $member['name']; ?></h4>
        <p><?php echo $member['role']; ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <h2 style="margin: 2rem 0 1rem;">our values</h2>
    
    <?php
      // Values data
      $values = [
        ['icon' => 'fas fa-heart', 'label' => 'open by default'],
        ['icon' => 'fas fa-handshake', 'label' => 'privacy first'],
        ['icon' => 'fas fa-tree', 'label' => 'sustainable code']
      ];
    ?>
    <div class="values-box">
      <?php foreach ($values as $value): ?>
      <div class="value-item">
        <i class="<?php echo $value['icon']; ?>"></i>
        <strong><?php echo $value['label']; ?></strong>
      </div>
      <?php endforeach; ?>
    </div>

    <?php
      // Location text
      $location = "📍 global · remote · always building";
    ?>
    <p class="location"><?php echo $location; ?></p>
  </main>

  <footer>
    <div class="container">
      <p>© <?php echo date("Y"); ?> BuildNest. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>