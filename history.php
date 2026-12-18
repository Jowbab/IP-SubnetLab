<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Review saved IPv4 subnet calculations.">
  <title>Calculation History</title>
  <link rel="icon" type="image/jpeg" href="assets/images/subnetlab-icon.jpg">
  <link rel="stylesheet" href="assets/css/style.css?v=20261217">
</head>
<body>
  <header class="topbar">
    <a class="brand" href="index.php"><img class="brand-mark" src="assets/images/subnetlab-icon.jpg" alt="" aria-hidden="true"><span>Subnet<span class="brand-light">Lab</span></span></a>
    <nav class="topbar-nav" aria-label="Primary navigation">
      <a href="index.php">Calculator</a>
      <a href="challenge.php">Challenge</a>
      <a class="active" href="history.php">History</a>
    </nav>
  </header>

  <main class="container review-page">
    <section class="review-hero">
      <div class="review-hero-text">
        <p class="eyebrow">STORAGE</p>
        <h1>Calculation history</h1>
        <p class="subtitle">Recent calculations saved on this server. Select an IP / Prefix to review its solution.</p>
      </div>
    </section>

    <section class="panel history-panel">
      <div class="panel-heading history-heading">
        <div><p class="eyebrow">SAVED CALCULATIONS</p><h2>Recent results</h2></div>
        <div class="history-actions">
          <a class="secondary-btn review-latest-btn" id="reviewLatest" href="review.php" hidden>Review latest</a>
          <button class="text-btn" id="clearHistory" type="button">Clear history</button>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>IP / Prefix</th><th>Network address</th><th>Subnet mask</th><th>Date calculated</th></tr></thead>
          <tbody id="historyBody"><tr><td colspan="4" class="table-empty">Loading history…</td></tr></tbody>
        </table>
      </div>
    </section>

    <footer><span>SubnetLab © 2026. All Rights Reserved.</span><span>Made By DAWG</span></footer>
  </main>
  <script src="assets/js/history.js?v=20261217"></script>
</body>
</html>
