<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BuildNest - Functionality</title>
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
      margin-bottom: 3rem;
    }
    
    .step-item {
      display: flex;
      gap: 2rem;
      background: white;
      padding: 2rem;
      border-radius: 2rem;
      margin-bottom: 1.5rem;
      border: 1px solid #eef2f6;
    }
    .step-number {
      background: #2563eb;
      color: white;
      width: 3.5rem;
      height: 3.5rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      font-weight: bold;
      flex-shrink: 0;
    }
    .step-content h3 {
      font-size: 1.8rem;
      margin-bottom: 0.5rem;
    }
    .step-content p {
      font-size: 1.1rem;
      color: #334155;
    }
    
    .advanced-box {
      background: #0b223a;
      color: white;
      border-radius: 2.5rem;
      padding: 2.5rem;
      margin: 3rem 0;
    }
    .advanced-box h3 {
      color: white;
      font-size: 2rem;
      margin-bottom: 1rem;
    }
    .advanced-box p {
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
    }
    .badge {
      background: #2563eb;
      color: white;
      padding: 0.5rem 1.2rem;
      border-radius: 40px;
      display: inline-block;
      margin-right: 1rem;
      margin-bottom: 0.5rem;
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
          <a href="functionality.php" class="active">Functionality</a>
          <a href="about.php">About Us</a>
        </div>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php
      // Dynamic heading and subheading
      $page_title = "how it works — one step at a time.";
      $page_subhead = "from zero to fully functional in minutes. follow the natural flow.";
    ?>
    <h1><?php echo $page_title; ?></h1>
    <p class="subhead"><?php echo $page_subhead; ?></p>

    <?php
      // Step data array (step number, title, description)
      $steps = [
        [
          'number' => 1,
          'title' => 'create a workspace',
          'desc' => 'sign up, name your project, invite teammates via email or link. workspaces isolate your data and settings.'
        ],
        [
          'number' => 2,
          'title' => 'build your first blueprint',
          'desc' => 'use the <strong>visual editor</strong> or start from a template. add blocks, define logic, and connect data sources.'
        ],
        [
          'number' => 3,
          'title' => 'test & iterate',
          'desc' => 'preview instantly on desktop/mobile. run A/B tests or use the built-in simulator to validate flows.'
        ],
        [
          'number' => 4,
          'title' => 'deploy & monitor',
          'desc' => 'publish to staging or production with one click. monitor logs, performance, and user feedback in real time.'
        ]
      ];

      // Loop through steps and output HTML
      foreach ($steps as $step) {
        echo '<div class="step-item">';
        echo '<div class="step-number">' . $step['number'] . '</div>';
        echo '<div class="step-content">';
        echo '<h3>' . $step['title'] . '</h3>';
        echo '<p>' . $step['desc'] . '</p>';
        echo '</div>';
        echo '</div>';
      }
    ?>

    <?php
      // Advanced box content as variables (optional)
      $advanced_title = "⚙️ advanced functionality";
      $advanced_text = "custom scripts, webhook triggers, scheduled jobs, and role‑based dashboards — all accessible via the same interface.";
      $badges = ["extend with code", "serverless functions"];
    ?>
    <div class="advanced-box">
      <h3><?php echo $advanced_title; ?></h3>
      <p><?php echo $advanced_text; ?></p>
      <div>
        <?php foreach ($badges as $badge): ?>
          <span class="badge"><?php echo $badge; ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </main>

  <footer>
    <div class="container">
      <p>© <?php echo date("Y"); ?> BuildNest. All rights reserved.</p>
    </div>
  </footer>
</body>
</html>